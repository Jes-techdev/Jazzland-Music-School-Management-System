@extends('layouts.dashboard')

@section('title', 'My Programmes')
@section('page-heading', 'My Programmes')

@section('content')

<div class="mb-4">
    <h4>My Programmes</h4>
    <p class="text-muted">
        View your programme enrolments, programme details and scheduled sessions.
    </p>
</div>

{{-- Confirmed Programme Enrolments --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Confirmed Programmes</h5>
        <span class="badge bg-success">
            {{ $confirmedEnrolments->count() }}
        </span>
    </div>

    @forelse($confirmedEnrolments as $enrolment)
        @php
            $programme = $enrolment->programme;
        @endphp

        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">
                        {{ $programme?->title ?? 'Programme unavailable' }}
                    </h6>
                    <span class="badge bg-success">Confirmed</span>
                </div>

                @if($programme)
                    <div class="text-muted small">
                        {{ $programme->status ? ucfirst($programme->status) : 'Status unavailable' }}
                    </div>
                @endif
            </div>

            @if($programme)
                @if($programme->description)
                    <p class="mt-3 mb-2">
                        {{ $programme->description }}
                    </p>
                @endif

                <p class="mb-1">
                    <strong>Programme dates:</strong>
                    {{ $programme->start_date?->format('d M Y') ?? 'Not specified' }}
                    –
                    {{ $programme->end_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            @endif

            <p class="mb-3">
                <strong>Enrolled on:</strong>
                {{ $enrolment->enrolled_at?->format('d M Y') ?? 'Not recorded' }}
            </p>

            <hr>

            <h6 class="mb-3">Scheduled Sessions</h6>

            @if($programme && $programme->sessions->isNotEmpty())
                @foreach($programme->sessions->sortBy(fn($session) => $session->session_date?->format('Y-m-d').' '.$session->start_time) as $session)
                    <div class="bg-light rounded p-3 mb-2">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <strong>
                                {{ $session->course?->name ?? 'Course not specified' }}
                            </strong>

                            <span class="badge bg-secondary">
                                {{ ucfirst(str_replace('_', ' ', $session->status)) }}
                            </span>
                        </div>

                        <p class="small mb-1 mt-2">
                            <strong>Date:</strong>
                            {{ $session->session_date?->format('D, d M Y') ?? 'Not specified' }}
                        </p>

                        <p class="small mb-1">
                            <strong>Time:</strong>
                            @if($session->start_time && $session->end_time)
                                {{ \Carbon\Carbon::parse($session->start_time)->format('h:i A') }}
                                –
                                {{ \Carbon\Carbon::parse($session->end_time)->format('h:i A') }}
                            @else
                                Not specified
                            @endif
                        </p>

                        <p class="small mb-1">
                            <strong>Instructor:</strong>
                            @if($session->instructor)
                                {{ $session->instructor->first_name }}
                                {{ $session->instructor->last_name }}
                            @else
                                Not assigned
                            @endif
                        </p>

                        <p class="small mb-0">
                            <strong>Location:</strong>
                            {{ $session->location ?: 'To be confirmed' }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('student.programme-sessions.show', $session) }}"
                            class="btn btn-sm btn-outline-primary">
                                View Session Details
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted mb-0">
                    No sessions have been scheduled for this programme yet.
                </p>
            @endif
        </div>
    @empty
        <p class="text-muted mb-0">
            You have no confirmed programme enrolments.
        </p>
    @endforelse
</div>

{{-- Pending Programme Enrolments --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Pending Enrolments</h5>
        <span class="badge bg-warning text-dark">
            {{ $pendingEnrolments->count() }}
        </span>
    </div>

    @forelse($pendingEnrolments as $enrolment)
        <div class="border rounded p-3 mb-3">
            <h6 class="mb-1">
                {{ $enrolment->programme?->title ?? 'Programme unavailable' }}
            </h6>

            <span class="badge bg-warning text-dark">
                Awaiting approval
            </span>

            @if($enrolment->programme)
                <p class="mt-3 mb-1">
                    <strong>Programme dates:</strong>
                    {{ $enrolment->programme->start_date?->format('d M Y') ?? 'Not specified' }}
                    –
                    {{ $enrolment->programme->end_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            @endif

            <p class="mb-0">
                <strong>Enrolled on:</strong>
                {{ $enrolment->enrolled_at?->format('d M Y') ?? 'Not recorded' }}
            </p>
        </div>
    @empty
        <p class="text-muted mb-0">
            You have no pending programme enrolment requests.
        </p>
    @endforelse
</div>


{{-- Completed Programme Enrolments --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Completed Programmes</h5>
        <span class="badge bg-primary">
            {{ $completedEnrolments->count() }}
        </span>
    </div>

    @forelse($completedEnrolments as $enrolment)
        @php
            $programme = $enrolment->programme;
        @endphp

        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">
                        {{ $programme?->title ?? 'Programme unavailable' }}
                    </h6>

                    <span class="badge bg-primary">Completed</span>
                </div>

                @if($programme)
                    <div class="text-muted small">
                        {{ $programme->status ? ucfirst($programme->status) : 'Status unavailable' }}
                    </div>
                @endif
            </div>

            @if($programme)
                @if($programme->description)
                    <p class="mt-3 mb-2">
                        {{ $programme->description }}
                    </p>
                @endif

                <p class="mb-1">
                    <strong>Programme dates:</strong>
                    {{ $programme->start_date?->format('d M Y') ?? 'Not specified' }}
                    –
                    {{ $programme->end_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            @endif

            <p class="mb-3">
                <strong>Enrolled on:</strong>
                {{ $enrolment->enrolled_at?->format('d M Y') ?? 'Not recorded' }}
            </p>

            <hr>

            <h6 class="mb-3">Programme Sessions (History)</h6>

            @if($programme && $programme->sessions->isNotEmpty())
                @foreach($programme->sessions->sortBy(fn($session) => $session->session_date?->format('Y-m-d').' '.$session->start_time) as $session)
                    <div class="bg-light rounded p-3 mb-2">
                        <div class="d-flex justify-content-between flex-wrap gap-2">
                            <strong>
                                {{ $session->course?->name ?? 'Course not specified' }}
                            </strong>

                            <span class="badge bg-secondary">
                                {{ ucfirst(str_replace('_', ' ', $session->status)) }}
                            </span>
                        </div>

                        <p class="small mb-1 mt-2">
                            <strong>Date:</strong>
                            {{ $session->session_date?->format('D, d M Y') ?? 'Not specified' }}
                        </p>

                        <p class="small mb-1">
                            <strong>Time:</strong>
                            @if($session->start_time && $session->end_time)
                                {{ \Carbon\Carbon::parse($session->start_time)->format('h:i A') }}
                                –
                                {{ \Carbon\Carbon::parse($session->end_time)->format('h:i A') }}
                            @else
                                Not specified
                            @endif
                        </p>

                        <p class="small mb-1">
                            <strong>Instructor:</strong>
                            @if($session->instructor)
                                {{ $session->instructor->first_name }}
                                {{ $session->instructor->last_name }}
                            @else
                                Not assigned
                            @endif
                        </p>

                        <p class="small mb-0">
                            <strong>Location:</strong>
                            {{ $session->location ?: 'To be confirmed' }}
                        </p>

                        <div class="mt-3">
                            <a href="{{ route('student.programme-sessions.show', $session) }}"
                               class="btn btn-sm btn-outline-primary">
                                View Session Details
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <p class="text-muted mb-0">
                    No sessions are available for this completed programme.
                </p>
            @endif
        </div>
    @empty
        <p class="text-muted mb-0">
            You have no completed programme enrolments.
        </p>
    @endforelse
</div>


{{-- Other Programme Enrolments --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Other Enrolments</h5>
        <span class="badge bg-secondary">
            {{ $otherEnrolments->count() }}
        </span>
    </div>

    @forelse($otherEnrolments as $enrolment)
        <div class="border rounded p-3 mb-3">
            <h6 class="mb-1">
                {{ $enrolment->programme?->title ?? 'Programme unavailable' }}
            </h6>

            <span class="badge bg-secondary">
                {{ ucfirst(str_replace('_', ' ', $enrolment->status)) }}
            </span>

            @if($enrolment->programme)
                <p class="mt-3 mb-0">
                    <strong>Programme dates:</strong>
                    {{ $enrolment->programme->start_date?->format('d M Y') ?? 'Not specified' }}
                    –
                    {{ $enrolment->programme->end_date?->format('d M Y') ?? 'Not specified' }}
                </p>
            @endif
        </div>
    @empty
        <p class="text-muted mb-0">
            You have no other programme enrolments.
        </p>
    @endforelse
</div>

<div class="mt-3">
    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">
        Back to Dashboard
    </a>
</div>

@endsection