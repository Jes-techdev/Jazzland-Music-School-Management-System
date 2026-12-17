@extends('layouts.dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">
            {{ $student->first_name }} {{ $student->last_name }}
        </h3>
        <p class="text-muted mb-0">Student profile</p>
    </div>

    <a href="{{ route('manager.students.edit', $student) }}"
        class="btn btn-primary">Edit Student</a>
</div>

<div class="content-card">

    {{-- Personal Information --}}
    <h5 class="fw-bold mb-3">Personal Information</h5>

    <p><strong>Date of Birth:</strong> {{ $student->date_of_birth ?? 'Not provided' }}</p>
    <p><strong>Gender:</strong> {{ ucfirst($student->gender ?? 'Not provided') }}</p>
    <p><strong>Status:</strong> {{ ucfirst($student->status) }}</p>

    <hr>

    {{-- Student Portal Account --}}
    <h5 class="fw-bold mb-3">Student Portal Account</h5>

    @if(!$student->user)

        <div class="alert alert-warning">
            This student does not have a login account yet.
        </div>

        @if($student->status === 'active')
            <form method="POST"
                action="{{ route('manager.students.create-account', $student) }}">

                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">
                        Student Email Address (Optional)
                    </label>

                    <input type="email"
                        name="email"
                        id="email"
                        class="form-control"
                        value="{{ old('email') }}"
                        placeholder="Enter email if available">

                    <div class="form-text">
                        If the student does not have an email address, leave this blank.
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">
                    Create Student Account
                </button>
            </form>
        @else
            <p class="text-muted">
                Only active students can have login accounts.
                Activate this student's profile first.
            </p>
        @endif

    @else

        <div class="border rounded p-3 mb-3">

            <p>
                <strong>Username:</strong>
                {{ $student->user->username }}
            </p>

            <p>
                <strong>Email:</strong>
                {{ $student->user->email ?? 'Not provided' }}
            </p>

            <p>
                <strong>Account Status:</strong>

                @if($student->account_status === 'active')
                    <span class="badge bg-success">Active</span>
                @elseif($student->account_status === 'suspended')
                    <span class="badge bg-danger">Suspended</span>
                @else
                    <span class="badge bg-warning text-dark">Pending Setup</span>
                @endif
            </p>

            @if($student->account_status === 'pending')

            <a href="{{ route('manager.students.account-setup', $student) }}"
                class="btn btn-primary">
                Complete Password Setup
            </a>

        @elseif($student->account_status === 'active')

            <div class="alert alert-success">
                This student account is active.
            </div>

            @if($student->status === 'active')

                <form method="POST"
                    action="{{ route('manager.students.suspend-account', $student) }}"
                    onsubmit="return confirm('Are you sure you want to suspend this student account?');">

                    @csrf

                    <div class="mb-3">
                        <label for="suspension_reason" class="form-label">
                            Reason for suspension
                        </label>

                        <textarea
                            name="reason"
                            id="suspension_reason"
                            class="form-control"
                            rows="3"
                            maxlength="5000"
                            required
                            placeholder="Explain why this account is being suspended..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-danger">
                        Suspend Student Account
                    </button>

                </form>

            @endif

            @elseif($student->account_status === 'suspended')

                @if($student->status === 'active')

                    <div class="alert alert-warning">
                        This account is suspended.

                        Reactivation is only possible when valid student-account
                        consent has been granted.
                    </div>

                    <form method="POST"
                        action="{{ route('manager.students.reactivate-account', $student) }}"
                        onsubmit="return confirm('Are you sure you want to reactivate this student account?');">

                        @csrf

                        <button type="submit" class="btn btn-success">
                            Reactivate Student Account
                        </button>

                    </form>

                @else

                    <p class="text-danger small mb-0">
                        This student's profile is inactive.
                        Activate the student profile before reactivating the account.
                    </p>

                @endif

            @endif
        </div>

    @endif

    <hr>

    {{-- Guardians --}}

    <h5 class="fw-bold mb-3">Guardians</h5>

    @forelse($student->guardians as $guardian)
        <div class="border rounded p-3 mb-2">
            <strong>{{ $guardian->first_name }} {{ $guardian->last_name }}</strong>
            <div class="text-muted small">{{ $guardian->phone }}</div>
            <div class="small">
                {{ $guardian->pivot->relationship_type ?? 'Relationship not specified' }}
                @if($guardian->pivot->is_primary)
                    · Primary guardian
                @endif
            </div>
        </div>
    @empty
        <p class="text-muted">No guardians linked yet.</p>
    @endforelse

    <hr>

    {{-- Consent Management --}}
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h5 class="fw-bold mb-1">Consent Management</h5>
            <p class="text-muted small mb-0">
                Consent decisions and their recorded history.
            </p>
        </div>
    </div>

    @foreach($consentTypes as $type => $details)

        @php
            $typeConsents = $student->consents
                ->where('consent_type', $type);

            $latestConsent = $typeConsents->first();
        @endphp

        <div class="border rounded p-3 mb-3">

            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <strong>{{ $details['label'] }}</strong>
                    <p class="text-muted small mb-2">
                        {{ $details['description'] }}
                    </p>
                </div>

                @if(!$latestConsent)
                    <span class="badge bg-secondary">No decision recorded</span>
                @elseif($latestConsent->withdrawn_at)
                    <span class="badge bg-warning text-dark">Withdrawn</span>
                @elseif($latestConsent->status === 'granted')
                    <span class="badge bg-success">Granted</span>
                @else
                    <span class="badge bg-danger">Declined</span>
                @endif
            </div>

            @if($latestConsent)
                <div class="small mt-2">
                    <div>
                        <strong>Latest decision:</strong>
                        {{ ucfirst($latestConsent->status) }}
                    </div>

                    <div>
                        <strong>Consent giver:</strong>
                        {{ ucfirst($latestConsent->consented_by_type) }}

                        @if($latestConsent->consented_by_type === 'guardian' && $latestConsent->guardian)
                            — {{ $latestConsent->guardian->first_name }}
                            {{ $latestConsent->guardian->last_name }}
                        @elseif($latestConsent->consentedByUser)
                            — {{ $latestConsent->consentedByUser->name }}
                        @endif
                    </div>

                    <div>
                        <strong>Decision date:</strong>
                        {{ $latestConsent->decided_at?->format('d M Y, h:i A') ?? 'Not available' }}
                    </div>

                    <div>
                        <strong>Method:</strong>
                        {{ config('student_consents.methods.'.$latestConsent->method, $latestConsent->method) }}
                    </div>

                    <div>
                        <strong>Version:</strong>
                        {{ $latestConsent->consent_version }}
                    </div>

                    @if($latestConsent->withdrawn_at)
                        <div class="border rounded p-3 mt-3 bg-light">
                            <h6 class="fw-bold text-danger mb-2">
                                Withdrawal Information
                            </h6>

                            <div>
                                <strong>Withdrawn on:</strong>
                                {{ $latestConsent->withdrawn_at->format('d M Y, h:i A') }}
                            </div>

                            <div>
                                <strong>Withdrawn by:</strong>
                                {{ $latestConsent->withdrawnByUser?->name ?? 'User record unavailable' }}
                            </div>

                            <div>
                                <strong>Withdrawal method:</strong>
                                {{ config(
                                    'student_consents.methods.'.$latestConsent->withdrawal_method,
                                    ucfirst(str_replace('_', ' ', $latestConsent->withdrawal_method ?? 'Not specified'))
                                ) }}
                            </div>

                            @if($latestConsent->withdrawal_evidence_reference)
                                <div>
                                    <strong>Withdrawal evidence reference:</strong>
                                    {{ $latestConsent->withdrawal_evidence_reference }}
                                </div>
                            @endif

                            @if($latestConsent->withdrawal_notes)
                                <div class="mt-2">
                                    <strong>Withdrawal notes:</strong>
                                    {{ $latestConsent->withdrawal_notes }}
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($latestConsent->recordedByUser)
                        <div>
                            <strong>Recorded by:</strong>
                            {{ $latestConsent->recordedByUser->name }}
                        </div>
                    @endif

                    @if($latestConsent->evidence_reference)
                        <div>
                            <strong>Evidence reference:</strong>
                            {{ $latestConsent->evidence_reference }}
                        </div>
                    @endif

                    @if($latestConsent->notes)
                        <div class="mt-2">
                            <strong>Notes:</strong>
                            {{ $latestConsent->notes }}
                        </div>
                    @endif
                </div>
                {{-- Manager consent withdrawal form --}}
                @if($latestConsent->status === 'granted' && !$latestConsent->withdrawn_at)

                    <hr>

                    <details>
                        <summary class="text-danger fw-semibold">
                            Record Consent Withdrawal
                        </summary>

                        <form method="POST"
                            action="{{ route(
                                'manager.students.consents.withdraw',
                                [$student, $latestConsent]
                            ) }}"
                            class="mt-3">

                            @csrf

                            <div class="alert alert-warning small">
                                This will record the withdrawal of the current consent.
                                The original consent decision will remain in the history.
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Withdrawal Method
                                </label>

                                <select name="withdrawal_method"
                                    class="form-select"
                                    required>

                                    <option value="">Select method</option>

                                    <option value="paper_form">
                                        Paper Form
                                    </option>

                                    <option value="in_person">
                                        In Person
                                    </option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Withdrawal Evidence Reference
                                </label>

                                <input type="text"
                                    name="withdrawal_evidence_reference"
                                    class="form-control"
                                    maxlength="255"
                                    placeholder="e.g. Signed withdrawal form reference">

                                <div class="form-text">
                                    Optional reference for locating the withdrawal document.
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-semibold">
                                    Withdrawal Notes
                                </label>

                                <textarea name="withdrawal_notes"
                                    class="form-control"
                                    rows="3"
                                    maxlength="5000"
                                    placeholder="Explain the withdrawal request and how it was received..."
                                    required></textarea>
                            </div>

                            <button type="submit" class="btn btn-danger">
                                Record Withdrawal
                            </button>

                        </form>
                    </details>

                @endif
            @else
                <p class="small text-muted mb-0">
                    No consent decision has been recorded for this purpose.
                </p>
            @endif

            {{-- Previous decisions --}}
            @if($typeConsents->count() > 1)
                <hr>

                <details>
                    <summary class="small fw-semibold">
                        View previous decisions ({{ $typeConsents->count() - 1 }})
                    </summary>

                    @foreach($typeConsents->skip(1) as $previousConsent)
                        <div class="border-start ps-3 mt-3 small">
                            <strong>{{ ucfirst($previousConsent->status) }}</strong>

                            @if($previousConsent->withdrawn_at)
                                <span class="text-danger">(Withdrawn)</span>

                                <div class="mt-2">
                                    <strong>Withdrawal information</strong>

                                    <div>
                                        Withdrawn on:
                                        {{ $previousConsent->withdrawn_at->format('d M Y, h:i A') }}
                                    </div>

                                    <div>
                                        Withdrawn by:
                                        {{ $previousConsent->withdrawnByUser?->name ?? 'User record unavailable' }}
                                    </div>

                                    <div>
                                        Method:
                                        {{ config(
                                            'student_consents.methods.'.$previousConsent->withdrawal_method,
                                            ucfirst(str_replace('_', ' ', $previousConsent->withdrawal_method ?? 'Not specified'))
                                        ) }}
                                    </div>

                                    @if($previousConsent->withdrawal_evidence_reference)
                                        <div>
                                            Evidence reference:
                                            {{ $previousConsent->withdrawal_evidence_reference }}
                                        </div>
                                    @endif

                                    @if($previousConsent->withdrawal_notes)
                                        <div>
                                            Notes:
                                            {{ $previousConsent->withdrawal_notes }}
                                        </div>
                                    @endif
                                </div>
                            @endif

                            <div class="text-muted">
                                {{ $previousConsent->decided_at?->format('d M Y, h:i A') }}
                                · Version {{ $previousConsent->consent_version }}
                            </div>

                            <div>
                                Method:
                                {{ config('student_consents.methods.'.$previousConsent->method, $previousConsent->method) }}
                            </div>
                        </div>
                    @endforeach
                </details>
            @endif

        </div>

    
    @endforeach

    <hr>

    {{-- Record a new consent decision --}}
    @php
        $isAdult = $student->date_of_birth
            && \Illuminate\Support\Carbon::parse($student->date_of_birth)->age >= 18;
    @endphp

    <h5 class="fw-bold mb-2">Record a Consent Decision</h5>

    <p class="text-muted small">
        Record a decision received through a paper form or in-person process.
        Previous decisions will remain in the consent history.
    </p>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if(!$student->date_of_birth)
        <div class="alert alert-warning">
            A date of birth is required before recording consent.
            Please update the student's profile first.
        </div>
    @else

        <form method="POST"
            action="{{ route('manager.students.consents.store', $student) }}">

            @csrf

            <div class="mb-3">
                <label class="form-label fw-semibold">Consent Purpose</label>

                <select name="consent_type" class="form-select" required>
                    <option value="">Select consent purpose</option>

                    @foreach($consentTypes as $type => $details)
                        <option value="{{ $type }}"
                            {{ old('consent_type') == $type ? 'selected' : '' }}>
                            {{ $details['label'] }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Decision</label>

                <select name="status" class="form-select" required>
                    <option value="">Select decision</option>
                    <option value="granted" {{ old('status') == 'granted' ? 'selected' : '' }}>
                        Granted
                    </option>
                    <option value="declined" {{ old('status') == 'declined' ? 'selected' : '' }}>
                        Declined
                    </option>
                </select>
            </div>

            @if($isAdult)

                <div class="alert alert-info">
                    <strong>Adult student:</strong>
                    {{ $student->first_name }} {{ $student->last_name }}
                    will be recorded as the person giving consent.
                </div>

            @else

                <div class="mb-3">
                    <label class="form-label fw-semibold">Guardian giving consent</label>

                    <select name="guardian_id" class="form-select" required>
                        <option value="">Select linked guardian</option>

                        @foreach($student->guardians as $guardian)
                            <option value="{{ $guardian->id }}"
                                {{ old('guardian_id') == $guardian->id ? 'selected' : '' }}>
                                {{ $guardian->first_name }} {{ $guardian->last_name }}
                                @if($guardian->pivot->is_primary)
                                    (Primary guardian)
                                @endif
                            </option>
                        @endforeach
                    </select>

                    @if($student->guardians->isEmpty())
                        <div class="form-text text-danger">
                            No guardian is linked to this student.
                            Link a guardian before recording consent.
                        </div>
                    @endif
                </div>

            @endif

            <div class="mb-3">
                <label class="form-label fw-semibold">Recording Method</label>

                <select name="method" class="form-select" required>
                    <option value="">Select method</option>
                    <option value="paper_form"
                        {{ old('method') == 'paper_form' ? 'selected' : '' }}>
                        Paper Form
                    </option>
                    <option value="in_person"
                        {{ old('method') == 'in_person' ? 'selected' : '' }}>
                        In Person
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Consent Version</label>

                <input type="text"
                    name="consent_version"
                    class="form-control"
                    value="{{ old('consent_version', '1.0') }}"
                    maxlength="30"
                    required>

                <div class="form-text">
                    The version of the consent wording or form used.
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Evidence Reference</label>

                <input type="text"
                    name="evidence_reference"
                    class="form-control"
                    value="{{ old('evidence_reference') }}"
                    maxlength="255"
                    placeholder="e.g. Signed form reference">

                <div class="form-text">
                    Optional reference for locating the signed form or other evidence.
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label fw-semibold">Notes</label>

                <textarea name="notes"
                    class="form-control"
                    rows="3"
                    maxlength="5000"
                    placeholder="Additional information about this decision...">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Record Consent Decision
            </button>

        </form>

    @endif

    </div>      

@endsection

