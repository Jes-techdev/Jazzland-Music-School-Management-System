@extends('layouts.public')

@section('title', 'Parent Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h2>Welcome, {{ $guardian->first_name }}</h2>
        <p class="text-muted mb-0">Manage your family and music lessons.</p>
    </div>

    <div class="d-flex gap-2">
        <a href="{{ route('parent.programmes.index') }}"
           class="btn btn-outline-success">
            <i class="bi bi-music-note-list"></i> My Programme Enrolments
        </a>

        <a href="{{ route('parent.profile') }}" class="btn btn-outline-primary">
            <i class="bi bi-person"></i> My Profile
        </a>
    </div>
</div>

<div class="row g-3 mb-4">

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Registered Children</h6>
                <h2>{{ $students->count() }}</h2>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <h6 class="text-muted">Account Type</h6>
                <h4>Parent / Guardian</h4>
            </div>
        </div>
    </div>


    <div class="row g-3 mb-4">

    {{-- Total Children --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Total Children</p>
                        <h3 class="fw-bold mb-0">
                            {{ $totalChildren }}
                        </h3>
                    </div>
                    <div class="rounded-circle bg-primary-subtle p-3">
                        <i class="bi bi-people fs-4 text-primary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Active Children --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Active Children</p>
                        <h3 class="fw-bold text-success mb-0">
                            {{ $activeChildren }}
                        </h3>
                    </div>
                    <div class="rounded-circle bg-success-subtle p-3">
                        <i class="bi bi-person-check fs-4 text-success"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Inactive Children --}}
    <div class="col-md-4">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <p class="text-muted mb-1">Inactive Children</p>
                        <h3 class="fw-bold text-secondary mb-0">
                            {{ $inactiveChildren }}
                        </h3>
                    </div>
                    <div class="rounded-circle bg-secondary-subtle p-3">
                        <i class="bi bi-person-dash fs-4 text-secondary"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>


</div>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4>My Children</h4>

    <a href="{{ route('parent.students.create') }}"
       class="btn btn-primary">
        <i class="bi bi-plus-circle"></i> Add Child
    </a>
</div>


<div class="card border-0 shadow-sm">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">My Family</h5>
                <p class="text-muted small mb-0">
                    View and manage your children's information.
                </p>
            </div>

            <a href="{{ route('parent.students.index') }}"
               class="btn btn-outline-primary btn-sm">
                <i class="bi bi-people me-1"></i>
                View All Children
            </a>
        </div>

        <div class="row g-3">

            @forelse($students as $student)

                <div class="col-md-6 col-lg-4">
                    <div class="border rounded-3 p-3 h-100">

                        <div class="d-flex align-items-center mb-3">

                            <div class="rounded-circle bg-primary-subtle text-primary
                                        d-flex align-items-center justify-content-center me-3"
                                 style="width: 48px; height: 48px;">
                                <i class="bi bi-person-fill fs-4"></i>
                            </div>

                            <div>
                                <h6 class="fw-bold mb-1">
                                    {{ $student->first_name }}
                                    {{ $student->last_name }}
                                </h6>

                                <span class="badge
                                    {{ $student->status === 'active'
                                        ? 'bg-success-subtle text-success'
                                        : 'bg-secondary-subtle text-secondary' }}">
                                    {{ ucfirst($student->status) }}
                                </span>
                            </div>

                        </div>

                        <hr>

                        <div class="small mb-2">
                            <span class="text-muted">Date of Birth:</span>
                            <span class="fw-semibold">
                                {{ $student->date_of_birth
                                    ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y')
                                    : 'Not provided' }}
                            </span>
                        </div>

                        <div class="small mb-2">
                            <span class="text-muted">Age:</span>
                            <span class="fw-semibold">
                                {{ $student->date_of_birth
                                    ? \Carbon\Carbon::parse($student->date_of_birth)->age . ' years'
                                    : 'Not available' }}
                            </span>
                        </div>

                        <div class="small mb-3">
                            <span class="text-muted">Gender:</span>
                            <span class="fw-semibold">
                                {{ ucfirst($student->gender ?? 'Not provided') }}
                            </span>
                        </div>

                        <a href="{{ route('parent.students.edit', $student) }}"
                           class="btn btn-sm btn-outline-primary w-100">
                            <i class="bi bi-pencil-square me-1"></i>
                            Edit Child Details
                        </a>

                    </div>
                </div>

            @empty

                <div class="col-12 text-center py-5">
                    <i class="bi bi-people fs-1 text-muted"></i>

                    <h6 class="mt-3">No Children Registered</h6>

                    <p class="text-muted small mb-0">
                        You have not registered any children yet.
                    </p>
                </div>

            @endforelse

        </div>

    </div>
</div>


{{-- Upcoming Lessons --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h5 class="fw-bold mb-1">Upcoming Lessons</h5>
                <p class="text-muted small mb-0">
                    Your children's next scheduled music lessons.
                </p>
            </div>

            <span class="badge bg-primary-subtle text-primary">
                {{ $upcomingLessons->count() }} Upcoming
            </span>
        </div>

        <div class="table-responsive">
            <table class="table align-middle">
                <thead>
                    <tr>
                        <th>Child</th>
                        <th>Lesson</th>
                        <th>Instructor</th>
                        <th>Date & Time</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($upcomingLessons as $lesson)

                        <tr>
                            <td>
                                @foreach($lesson->students as $student)
                                    <div class="fw-semibold">
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </div>
                                @endforeach
                            </td>

                            <td>
                                {{ $lesson->course->name ?? 'N/A' }}
                                <div class="small text-muted">
                                    {{ ucfirst($lesson->appointment_type) }}
                                </div>
                            </td>

                            <td>
                                @forelse($lesson->instructors as $instructor)
                                    <div>
                                        {{ $instructor->first_name }}
                                        {{ $instructor->last_name }}
                                    </div>
                                @empty
                                    <span class="text-muted">Not assigned</span>
                                @endforelse
                            </td>

                            <td>
                                <div class="fw-semibold">
                                    {{ \Carbon\Carbon::parse($lesson->start_at)->format('d M Y') }}
                                </div>
                                <div class="small text-muted">
                                    {{ \Carbon\Carbon::parse($lesson->start_at)->format('h:i A') }}
                                </div>
                            </td>

                            <td>
                                <span class="badge
                                    {{ $lesson->status === 'confirmed'
                                        ? 'bg-success-subtle text-success'
                                        : 'bg-warning-subtle text-warning' }}">
                                    {{ ucfirst($lesson->status) }}
                                </span>
                            </td>
                        </tr>

                    @empty

                        <tr>
                            <td colspan="5" class="text-center text-muted py-4">
                                <i class="bi bi-calendar-x fs-3 d-block mb-2"></i>
                                No upcoming lessons scheduled.
                            </td>
                        </tr>

                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>


{{-- Parent Quick Actions --}}
<div class="card border-0 shadow-sm mt-4">
    <div class="card-body">

        <h5 class="fw-bold mb-1">Quick Actions</h5>

        <p class="text-muted small mb-4">
            Quickly access your family and music lesson services.
        </p>

        <div class="row g-3">

            {{-- Manage Children --}}
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('parent.students.index') }}"
                   class="text-decoration-none">
                    <div class="border rounded-3 p-3 h-100
                                d-flex align-items-center">
                        <div class="rounded-circle bg-primary-subtle
                                    text-primary p-3 me-3">
                            <i class="bi bi-people fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                Manage Children
                            </h6>
                            <small class="text-muted">
                                View and manage your children.
                            </small>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Book a Lesson --}}
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('parent.appointments.create') }}"
                   class="text-decoration-none">
                    <div class="border rounded-3 p-3 h-100
                                d-flex align-items-center">
                        <div class="rounded-circle bg-success-subtle
                                    text-success p-3 me-3">
                            <i class="bi bi-calendar-plus fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                Book a Lesson
                            </h6>
                            <small class="text-muted">
                                Request a music lesson.
                            </small>
                        </div>
                    </div>
                </a>
            </div>

            {{-- My Appointments --}}
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('parent.appointments.index') }}"
                   class="text-decoration-none">
                    <div class="border rounded-3 p-3 h-100
                                d-flex align-items-center">
                        <div class="rounded-circle bg-info-subtle
                                    text-info p-3 me-3">
                            <i class="bi bi-calendar-check fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                My Appointments
                            </h6>
                            <small class="text-muted">
                                View your booking history.
                            </small>
                        </div>
                    </div>
                </a>
            </div>

            {{-- Browse Programmes --}}
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('parent.programmes.index') }}"
                   class="text-decoration-none">
                    <div class="border rounded-3 p-3 h-100
                                d-flex align-items-center">
                        <div class="rounded-circle bg-warning-subtle
                                    text-warning p-3 me-3">
                            <i class="bi bi-music-note-list fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                Browse Programmes
                            </h6>
                            <small class="text-muted">
                                Explore available music programmes.
                            </small>
                        </div>
                    </div>
                </a>
            </div>

            {{-- My Profile --}}
            <div class="col-md-6 col-lg-4">
                <a href="{{ route('parent.profile') }}"
                   class="text-decoration-none">
                    <div class="border rounded-3 p-3 h-100
                                d-flex align-items-center">
                        <div class="rounded-circle bg-secondary-subtle
                                    text-secondary p-3 me-3">
                            <i class="bi bi-person-gear fs-4"></i>
                        </div>
                        <div>
                            <h6 class="fw-bold text-dark mb-1">
                                My Profile
                            </h6>
                            <small class="text-muted">
                                Update your account information.
                            </small>
                        </div>
                    </div>
                </a>
            </div>

        </div>
    </div>
</div>




@endsection
