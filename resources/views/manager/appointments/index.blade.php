@extends('layouts.dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Appointments</h3>
        <p class="text-muted mb-0">Manage individual and group lessons.</p>
    </div>

    <div class="d-flex gap-2 flex-wrap">

        <a href="{{ route('manager.appointments.requests') }}"
           class="btn btn-outline-warning">
            <i class="bi bi-inbox"></i>
            Pending Requests

            @if($pendingRequestsCount > 0)
                <span class="badge bg-danger ms-1">
                    {{ $pendingRequestsCount }}
                </span>
            @endif
        </a>

        <a href="{{ route('manager.appointments.create') }}"
           class="btn btn-primary">
            <i class="bi bi-plus-circle"></i> New Appointment
        </a>

    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div class="alert alert-danger">
        Please check the search and filter values.
        <ul class="mb-0 mt-2">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Search and filters --}}
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" action="{{ route('manager.appointments.index') }}">
            <div class="row g-3">

                <div class="col-md-6">
                    <label for="search" class="form-label">Search appointments</label>
                    <input
                        type="text"
                        name="search"
                        id="search"
                        class="form-control"
                        placeholder="Course, student, instructor or parent..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All statuses</option>
                        <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                        <option value="confirmed" @selected(request('status') === 'confirmed')>Confirmed</option>
                        <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                        <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelled</option>
                        <option value="no_show" @selected(request('status') === 'no_show')>No Show</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="appointment_type" class="form-label">Lesson type</label>
                    <select name="appointment_type" id="appointment_type" class="form-select">
                        <option value="">All types</option>
                        <option value="individual" @selected(request('appointment_type') === 'individual')>Individual</option>
                        <option value="group" @selected(request('appointment_type') === 'group')>Group</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="date_from" class="form-label">Date from</label>
                    <input
                        type="date"
                        name="date_from"
                        id="date_from"
                        class="form-control"
                        value="{{ request('date_from') }}"
                    >
                </div>

                <div class="col-md-3">
                    <label for="date_to" class="form-label">Date to</label>
                    <input
                        type="date"
                        name="date_to"
                        id="date_to"
                        class="form-control"
                        value="{{ request('date_to') }}"
                    >
                </div>

                <div class="col-md-6 d-flex align-items-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search"></i> Apply Filters
                    </button>

                    <a href="{{ route('manager.appointments.index') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-body">

        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="mb-0">Appointment Records</h5>
            <small class="text-muted">
                {{ $appointments->total() }} appointment(s) found
            </small>
        </div>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Course</th>
                        <th>Type</th>
                        <th>Students</th>
                        <th>Instructors</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($appointments as $appointment)
                        <tr>
                            <td>
                                {{ $appointment->start_at->format('d M Y') }}
                                <br>
                                <small class="text-muted">
                                    {{ $appointment->start_at->format('H:i') }}
                                    -
                                    {{ $appointment->end_at->format('H:i') }}
                                </small>
                            </td>

                            <td>{{ $appointment->course->name }}</td>

                            <td>
                                {{ ucfirst($appointment->appointment_type) }}
                            </td>

                            <td>
                                @forelse($appointment->students as $student)
                                    <div>
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </div>
                                @empty
                                    <span class="text-muted">None assigned</span>
                                @endforelse
                            </td>

                            <td>
                                @forelse($appointment->instructors as $instructor)
                                    <div>
                                        {{ $instructor->first_name }}
                                        {{ $instructor->last_name }}
                                    </div>
                                @empty
                                    <span class="text-muted">None assigned</span>
                                @endforelse
                            </td>

                            <td>
                                <span class="badge
                                    @if($appointment->status === 'confirmed') bg-success
                                    @elseif($appointment->status === 'pending') bg-warning text-dark
                                    @elseif($appointment->status === 'cancelled') bg-danger
                                    @elseif($appointment->status === 'completed') bg-primary
                                    @elseif($appointment->status === 'no_show') bg-dark
                                    @else bg-secondary
                                    @endif">
                                    {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                </span>
                            </td>

                            <td>
                                <a href="{{ route('manager.appointments.show', $appointment) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    View
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">
                                No appointments match your search or filters.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $appointments->links() }}

    </div>
</div>

@endsection
