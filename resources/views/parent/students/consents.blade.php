@extends('layouts.public')

@section('title', 'Student Consents')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Consent Management</h2>
        <p class="text-muted mb-0">
            Review consent decisions for
            {{ $student->first_name }} {{ $student->last_name }}.
        </p>
    </div>

    <a href="{{ route('parent.students.index') }}"
       class="btn btn-outline-secondary">
        Back to My Children
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="alert alert-info">
    <strong>Important:</strong>
    Consent decisions are recorded with their history. You may withdraw
    a consent that you personally granted through the Parent Portal.
    Withdrawal does not erase the original decision.
</div>

@php
    $consentTypes = config('student_consents.types', []);
    $statusLabels = config('student_consents.statuses', []);
    $methodLabels = config('student_consents.methods', []);
@endphp

@foreach($consentTypes as $type => $details)

    @php
        $typeConsents = $consents
            ->where('consent_type', $type)
            ->sortByDesc('decided_at');

        $latestConsent = $typeConsents->first();

        $isWithdrawn = $latestConsent && $latestConsent->withdrawn_at;

        $isMinor = $student->date_of_birth
            && \Carbon\Carbon::parse($student->date_of_birth)->age < 18;
    @endphp

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <h5 class="mb-1">{{ $details['label'] }}</h5>
                    <p class="text-muted mb-0">
                        {{ $details['description'] }}
                    </p>
                </div>

                @if(!$latestConsent)
                    <span class="badge bg-secondary">No decision recorded</span>
                @elseif($isWithdrawn)
                    <span class="badge bg-warning text-dark">Withdrawn</span>
                @else
                    <span class="badge {{ $latestConsent->status === 'granted' ? 'bg-success' : 'bg-danger' }}">
                        {{ $statusLabels[$latestConsent->status] ?? ucfirst($latestConsent->status) }}
                    </span>
                @endif
            </div>

            @if($latestConsent)
                <hr>

                <h6>Latest Decision</h6>

                <p class="mb-1">
                    <strong>Decision:</strong>
                    {{ $statusLabels[$latestConsent->status] ?? ucfirst($latestConsent->status) }}
                </p>

                <p class="mb-1">
                    <strong>Date:</strong>
                    {{ $latestConsent->decided_at?->format('d M Y, H:i') ?? 'Not recorded' }}
                </p>

                <p class="mb-1">
                    <strong>Recorded method:</strong>
                    {{ $methodLabels[$latestConsent->method] ?? ucfirst(str_replace('_', ' ', $latestConsent->method ?? '')) }}
                </p>

                <p class="mb-1">
                    <strong>Consent given by:</strong>
                    {{ $latestConsent->consentedByUser?->name ?? 'Not available' }}
                </p>

                @if($latestConsent->notes)
                    <p class="mb-1">
                        <strong>Notes:</strong>
                        {{ $latestConsent->notes }}
                    </p>
                @endif

                @if($isWithdrawn)
                    <div class="alert alert-warning mt-3 mb-0">
                        <h6>Withdrawal Details</h6>

                        <p class="mb-1">
                            <strong>Withdrawn on:</strong>
                            {{ $latestConsent->withdrawn_at->format('d M Y, H:i') }}
                        </p>

                        <p class="mb-1">
                            <strong>Withdrawn by:</strong>
                            {{ $latestConsent->withdrawnByUser?->name ?? 'Not available' }}
                        </p>

                        <p class="mb-1">
                            <strong>Method:</strong>
                            {{ $methodLabels[$latestConsent->withdrawal_method] ?? ucfirst(str_replace('_', ' ', $latestConsent->withdrawal_method ?? '')) }}
                        </p>

                        @if($latestConsent->withdrawal_notes)
                            <p class="mb-1">
                                <strong>Notes:</strong>
                                {{ $latestConsent->withdrawal_notes }}
                            </p>
                        @endif

                        @if($latestConsent->withdrawal_evidence_reference)
                            <p class="mb-0">
                                <strong>Evidence reference:</strong>
                                {{ $latestConsent->withdrawal_evidence_reference }}
                            </p>
                        @endif
                    </div>
                @endif

                @if($latestConsent->evidence_reference)
                    <p class="mt-2 mb-0">
                        <strong>Original evidence reference:</strong>
                        {{ $latestConsent->evidence_reference }}
                    </p>
                @endif

                {{-- Parent can withdraw only their own Parent Portal grant. --}}
                @if(
                    $latestConsent->status === 'granted' &&
                    !$latestConsent->withdrawn_at &&
                    $latestConsent->method === 'parent_portal' &&
                    $latestConsent->consented_by_type === 'guardian' &&
                    $latestConsent->consented_by_user_id === auth()->id() &&
                    $latestConsent->guardian_id === auth()->user()->guardian?->id
                )
                    <hr>

                    <h6>Withdraw This Consent</h6>

                    <p class="text-muted">
                        You may withdraw the consent you personally granted.
                        This action will be recorded in the consent history.
                    </p>

                    <form method="POST"
                          action="{{ route('parent.students.consents.withdraw', [$student, $latestConsent]) }}"
                          onsubmit="return confirm('Are you sure you want to withdraw this consent?');">

                        @csrf

                        <div class="mb-3">
                            <label class="form-label">Withdrawal notes</label>
                            <textarea name="withdrawal_notes"
                                      class="form-control"
                                      rows="3"
                                      maxlength="5000"
                                      required
                                      placeholder="Explain why you are withdrawing this consent."></textarea>
                        </div>

                        <input type="hidden"
                               name="withdrawal_method"
                               value="parent_portal">

                        <button type="submit" class="btn btn-outline-danger">
                            Withdraw Consent
                        </button>
                    </form>
                @endif

                @if($typeConsents->count() > 1)
                    <hr>

                    <h6>Previous Decisions</h6>

                    @foreach($typeConsents->skip(1) as $previous)
                        <div class="border rounded p-3 mb-2">
                            <p class="mb-1">
                                <strong>
                                    {{ $statusLabels[$previous->status] ?? ucfirst($previous->status) }}
                                </strong>
                                —
                                {{ $previous->decided_at?->format('d M Y, H:i') ?? 'Date unavailable' }}
                            </p>

                            <p class="mb-1">
                                Method:
                                {{ $methodLabels[$previous->method] ?? ucfirst(str_replace('_', ' ', $previous->method ?? '')) }}
                            </p>

                            @if($previous->withdrawn_at)
                                <p class="mb-1 text-warning">
                                    Withdrawn on:
                                    {{ $previous->withdrawn_at->format('d M Y, H:i') }}
                                </p>

                                <p class="mb-0">
                                    Withdrawal notes:
                                    {{ $previous->withdrawal_notes ?? 'None' }}
                                </p>
                            @endif
                        </div>
                    @endforeach
                @endif

            @else
                <hr>

                <p class="text-muted mb-0">
                    No consent decision has been recorded for this purpose.
                    Please contact the school if you would like to review
                    or provide a decision.
                </p>
            @endif

            <hr>

            @if($isMinor)

                <h6>Record a Consent Decision</h6>

                <p class="text-muted">
                    You may grant or decline this permission.
                    Each new decision is retained in the consent history.
                </p>

                <form method="POST"
                    action="{{ route('parent.students.consents.store', $student) }}">

                    @csrf

                    <input type="hidden"
                        name="consent_type"
                        value="{{ $type }}">

                    <div class="mb-3">
                        <label class="form-label">
                            Your decision
                        </label>

                        <select name="status" class="form-select" required>
                            <option value="">Select a decision</option>
                            <option value="granted">Grant permission</option>
                            <option value="declined">Decline permission</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">
                            Notes (optional)
                        </label>

                        <textarea name="notes"
                                class="form-control"
                                rows="2"
                                maxlength="5000"
                                placeholder="Additional information, if any."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Submit Decision
                    </button>

                </form>

            @elseif($student->date_of_birth)

                <div class="alert alert-info mb-0">
                    This student is 18 or older. Consent decisions must
                    be provided by the student through their own account
                    or through an authorised offline process.
                </div>

            @else

                <div class="alert alert-warning mb-0">
                    A date of birth is required before a consent decision
                    can be recorded. Please contact the school.
                </div>

            @endif

        </div>
    </div>

@endforeach

@endsection
