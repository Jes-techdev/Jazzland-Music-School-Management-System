@extends('layouts.dashboard')

@section('title', 'Manager Dashboard')
@section('page-heading', 'Overview')

@section('content')

<div class="mb-4">
    <h4>Welcome back, {{ auth()->user()->name }}!</h4>
    <p class="text-muted mb-0">
        Here's an overview of your music school's activities.
    </p>
</div>

{{-- Statistics --}}
<div class="row g-4 mb-4">

    <div class="col-md-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Total Students</p>
                    <h3>{{ number_format($totalStudents) }}</h3>
                    <small class="text-muted">
                        {{ number_format($activeStudents) }} active
                    </small>
                </div>
                <div class="stat-icon bg-primary-subtle text-primary">
                    <i class="bi bi-people"></i>
                </div>
            </div>
            <a href="{{ route('manager.students.index') }}"
               class="small text-decoration-none mt-3 d-inline-block">
                View students <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Active Instructors</p>
                    <h3>{{ number_format($activeInstructors) }}</h3>
                    <small class="text-muted">
                        {{ number_format($totalInstructors) }} total instructors
                    </small>
                </div>
                <div class="stat-icon bg-success-subtle text-success">
                    <i class="bi bi-person-workspace"></i>
                </div>
            </div>
            <a href="{{ route('manager.instructors.index') }}"
               class="small text-decoration-none mt-3 d-inline-block">
                View instructors <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Today's Appointments</p>
                    <h3>{{ number_format($todayAppointments) }}</h3>
                    <small class="text-muted">
                        {{ number_format($upcomingAppointmentsCount) }} upcoming
                    </small>
                </div>
                <div class="stat-icon bg-warning-subtle text-warning">
                    <i class="bi bi-calendar-check"></i>
                </div>
            </div>
            <a href="{{ route('manager.calendar') }}"
               class="small text-decoration-none mt-3 d-inline-block">
                View calendar <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card h-100">
            <div class="d-flex justify-content-between">
                <div>
                    <p class="text-muted mb-2">Pending Requests</p>
                    <h3>{{ number_format($pendingAppointmentRequests) }}</h3>
                    <small class="text-muted">
                        Awaiting manager attention
                    </small>
                </div>
                <div class="stat-icon bg-danger-subtle text-danger">
                    <i class="bi bi-clock-history"></i>
                </div>
            </div>
            <a href="{{ route('manager.appointments.requests') }}"
               class="small text-decoration-none mt-3 d-inline-block">
                Review requests <i class="bi bi-arrow-right"></i>
            </a>
        </div>
    </div>

</div>

{{-- Secondary statistics --}}
<div class="row g-4 mb-4">

    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Student Accounts Pending</p>
                    <h4 class="mb-0">
                        {{ number_format($pendingStudentAccounts) }}
                    </h4>
                </div>
                <i class="bi bi-person-lock fs-3 text-warning"></i>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Published Programmes</p>
                    <h4 class="mb-0">
                        {{ number_format($publishedProgrammes) }}
                    </h4>
                </div>
                <i class="bi bi-music-note-list fs-3 text-primary"></i>
            </div>
            <small class="text-muted">
                {{ number_format($confirmedEnrolments) }} confirmed enrolments
            </small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="content-card h-100">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <p class="text-muted mb-1">Inactive Instructors</p>
                    <h4 class="mb-0">
                        {{ number_format($inactiveInstructors) }}
                    </h4>
                </div>
                <i class="bi bi-person-dash fs-3 text-secondary"></i>
            </div>
        </div>
    </div>

</div>

{{-- Main dashboard sections --}}
<div class="row g-4">

    <div class="col-lg-8">

        {{-- Upcoming appointments --}}
        <div class="content-card mb-4">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Upcoming Appointments</h5>
                <a href="{{ route('manager.appointments.index') }}"
                   class="small text-decoration-none">
                    View all
                </a>
            </div>

            @forelse($upcomingAppointments as $appointment)

                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <div>
                            <strong>
                                {{ $appointment->course?->name ?? 'Course unavailable' }}
                            </strong>

                            <div class="small text-muted mt-1">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $appointment->start_at->format('D, d M Y') }}

                                <span class="mx-2">|</span>

                                <i class="bi bi-clock me-1"></i>
                                {{ $appointment->start_at->format('g:i A') }}
                                –
                                {{ $appointment->end_at->format('g:i A') }}
                            </div>

                            <div class="small text-muted mt-1">
                                <i class="bi bi-people me-1"></i>
                                {{ $appointment->students->pluck('first_name')->implode(', ') ?: 'No students assigned' }}
                            </div>

                            <div class="small text-muted mt-1">
                                <i class="bi bi-person-workspace me-1"></i>
                                {{ $appointment->instructors->map(fn ($instructor) => $instructor->first_name . ' ' . $instructor->last_name)->implode(', ') ?: 'No instructors assigned' }}
                            </div>
                        </div>

                        <div>
                            <span class="badge bg-success-subtle text-success">
                                Confirmed
                            </span>

                            <div class="mt-2">
                                <a href="{{ route('manager.appointments.show', $appointment) }}"
                                   class="small text-decoration-none">
                                    View details
                                </a>
                            </div>
                        </div>

                    </div>
                </div>

            @empty

                <div class="text-center py-5">
                    <i class="bi bi-calendar3 text-muted"
                       style="font-size: 40px;"></i>

                    <h6 class="mt-3">No upcoming appointments</h6>

                    <p class="text-muted mb-3">
                        Confirmed future lessons will appear here.
                    </p>

                    <a href="{{ route('manager.appointments.create') }}"
                       class="btn btn-sm btn-outline-primary">
                        Create appointment
                    </a>
                </div>

            @endforelse

        </div>

        {{-- Recent booking requests --}}
        <div class="content-card">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Recent Appointment Requests</h5>
                <a href="{{ route('manager.appointments.requests') }}"
                   class="small text-decoration-none">
                    View all requests
                </a>
            </div>

            @forelse($recentRequests as $request)

                <div class="border-bottom py-3">
                    <div class="d-flex justify-content-between flex-wrap gap-2">

                        <div>
                            <strong>
                                {{ $request->course?->name ?? 'Course unavailable' }}
                            </strong>

                            <div class="small text-muted mt-1">
                                Requested by:
                                {{ $request->requester?->name ?? 'Not available' }}
                            </div>

                            <div class="small text-muted mt-1">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $request->start_at->format('D, d M Y') }}
                                at
                                {{ $request->start_at->format('g:i A') }}
                            </div>
                        </div>

                        <div>
                            <span class="badge bg-warning-subtle text-warning">
                                Pending
                            </span>
                        </div>

                    </div>
                </div>

            @empty

                <div class="text-center py-4">
                    <i class="bi bi-inbox text-muted"
                       style="font-size: 36px;"></i>

                    <p class="text-muted mt-3 mb-0">
                        There are no pending appointment requests.
                    </p>
                </div>

            @endforelse

        </div>

    </div>

    {{-- Right sidebar --}}
    <div class="col-lg-4">

        {{-- Quick actions --}}
        <div class="content-card mb-4">

            <h5 class="mb-3">Quick Actions</h5>

            <div class="d-grid gap-2">

                <a href="{{ route('manager.students.create') }}"
                   class="btn btn-outline-primary text-start">
                    <i class="bi bi-person-plus me-2"></i>
                    Register Student
                </a>

                <a href="{{ route('manager.instructors.create') }}"
                   class="btn btn-outline-primary text-start">
                    <i class="bi bi-person-workspace me-2"></i>
                    Add Instructor
                </a>

                <a href="{{ route('manager.appointments.create') }}"
                   class="btn btn-outline-primary text-start">
                    <i class="bi bi-calendar-plus me-2"></i>
                    Create Appointment
                </a>

                <a href="{{ route('manager.programmes.create') }}"
                   class="btn btn-outline-primary text-start">
                    <i class="bi bi-music-note-list me-2"></i>
                    Create Programme
                </a>

                <a href="{{ route('manager.calendar') }}"
                   class="btn btn-outline-secondary text-start">
                    <i class="bi bi-calendar3 me-2"></i>
                    Open Calendar
                </a>

            </div>

        </div>

        {{-- School overview --}}
        <div class="content-card mb-4">

            <h5 class="mb-3">School Overview</h5>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Total students</span>
                <strong>{{ number_format($totalStudents) }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Total instructors</span>
                <strong>{{ number_format($totalInstructors) }}</strong>
            </div>

            <div class="d-flex justify-content-between mb-3">
                <span class="text-muted">Total appointments</span>
                <strong>{{ number_format($totalAppointments) }}</strong>
            </div>

            <div class="d-flex justify-content-between">
                <span class="text-muted">Confirmed enrolments</span>
                <strong>{{ number_format($confirmedEnrolments) }}</strong>
            </div>

        </div>

        {{-- System information --}}
        <div class="content-card">

            <h5 class="mb-3">System Information</h5>

            <p class="mb-2">
                <i class="bi bi-shield-check text-success me-2"></i>
                Authentication active
            </p>

            <p class="mb-2">
                <i class="bi bi-database-check text-success me-2"></i>
                Database connected
            </p>

            <p class="mb-0">
                <i class="bi bi-people text-primary me-2"></i>
                Role-based access enabled
            </p>

        </div>

    </div>

</div>

@endsection
