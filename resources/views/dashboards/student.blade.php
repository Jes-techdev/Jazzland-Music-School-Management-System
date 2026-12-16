@extends('layouts.dashboard')

@section('title', 'Student Dashboard')
@section('page-heading', 'Student Portal')

@section('content')

    {{-- Welcome section --}}
    <div class="content-card mb-4">
        <h4>Welcome, {{ $student->first_name }}!</h4>
        <p class="text-muted mb-0">
            Here is an overview of your music lessons and programmes.
        </p>
        <small class="text-muted">
            Student ID: {{ $student->id }}
            |
            Username: {{ auth()->user()->username }}
        </small>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="content-card h-100">
                <h6 class="text-muted">Confirmed Lessons</h6>
                <h2>{{ $confirmedAppointmentsCount }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card h-100">
                <h6 class="text-muted">Confirmed Programmes</h6>
                <h2>{{ $confirmedProgrammesCount }}</h2>
            </div>
        </div>

        <div class="col-md-4">
            <div class="content-card h-100">
                <h6 class="text-muted">Pending Enrolments</h6>
                <h2>{{ $pendingProgrammesCount }}</h2>
            </div>
        </div>

    </div>

    {{-- Upcoming lessons --}}
    <div class="content-card mb-4">

        <h5 class="fw-bold mb-3">My Upcoming Lessons</h5>

        @forelse($upcomingAppointments as $appointment)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $appointment->course?->name ?? 'Music Lesson' }}
                        </h6>

                        <p class="text-muted small mb-1">
                            {{ ucfirst($appointment->appointment_type) }} Lesson
                        </p>

                        <p class="mb-1">
                            <i class="bi bi-calendar3"></i>
                            {{ $appointment->start_at->format('D, d M Y') }}
                        </p>

                        <p class="mb-1">
                            <i class="bi bi-clock"></i>
                            {{ $appointment->start_at->format('g:i A') }}
                            -
                            {{ $appointment->end_at->format('g:i A') }}
                        </p>

                        @if($appointment->location)
                            <p class="mb-1">
                                <i class="bi bi-geo-alt"></i>
                                {{ $appointment->location }}
                            </p>
                        @endif

                        <p class="mb-0 small">
                            <strong>Instructor(s):</strong>

                            @forelse($appointment->instructors as $instructor)
                                {{ $instructor->first_name }}
                                {{ $instructor->last_name }}@if(!$loop->last), @endif
                            @empty
                                To be assigned
                            @endforelse
                        </p>
                    </div>

                    <div>
                        @if($appointment->status === 'confirmed')
                            <span class="badge bg-success">Confirmed</span>
                        @elseif($appointment->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </div>

                </div>

            </div>

        @empty

            <p class="text-muted mb-0">
                You currently have no upcoming lessons.
            </p>

        @endforelse

    </div>

    {{-- Programme enrolments --}}
    <div class="content-card">

        <h5 class="fw-bold mb-3">My Programme Enrolments</h5>

        @forelse($programmeEnrolments as $enrolment)

            <div class="border rounded p-3 mb-3">

                <div class="d-flex justify-content-between flex-wrap gap-2">

                    <div>
                        <h6 class="fw-bold mb-1">
                            {{ $enrolment->programme?->title ?? 'Programme' }}
                        </h6>

                        @if($enrolment->programme)
                            <p class="text-muted small mb-1">
                                {{ $enrolment->programme->start_date?->format('d M Y') }}
                                -
                                {{ $enrolment->programme->end_date?->format('d M Y') }}
                            </p>
                        @endif
                    </div>

                    <div>
                        @if($enrolment->status === 'confirmed')
                            <span class="badge bg-success">Confirmed</span>
                        @elseif($enrolment->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($enrolment->status === 'cancelled')
                            <span class="badge bg-danger">Cancelled</span>
                        @elseif($enrolment->status === 'completed')
                            <span class="badge bg-primary">Completed</span>
                        @endif
                    </div>

                </div>

            </div>

        @empty

            <p class="text-muted mb-0">
                You have not enrolled in any programmes yet.
            </p>

        @endforelse

    </div>

@endsection
