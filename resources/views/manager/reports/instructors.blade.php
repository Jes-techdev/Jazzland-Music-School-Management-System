@extends('layouts.dashboard')

@section('title', 'Instructor Report')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Instructor Report</h4>
            <p class="text-muted mb-0">
                Instructor details, availability and teaching workload.
            </p>
        </div>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Instructors</p>
                    <h3 class="mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Active Instructors</p>
                    <h3 class="text-success mb-0">{{ $stats['active'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Inactive Instructors</p>
                    <h3 class="text-secondary mb-0">{{ $stats['inactive'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Confirmed / Completed Appointments</p>
                    <h3 class="mb-0">{{ $stats['total_appointments'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Scheduled Programme Sessions</p>
                    <h3 class="mb-0">{{ $stats['total_programme_sessions'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Filter Instructor Report</h5>
        </div>

        <div class="card-body">
            <form method="GET"
                action="{{ route('manager.reports.instructors') }}">

                <div class="row g-3">

                    <div class="col-md-4">
                        <label for="status" class="form-label">
                            Instructor Status
                        </label>

                        <select name="status" id="status"
                            class="form-select">
                            <option value="">All Instructors</option>
                            <option value="active"
                                {{ request('status') === 'active' ? 'selected' : '' }}>
                                Active
                            </option>
                            <option value="inactive"
                                {{ request('status') === 'inactive' ? 'selected' : '' }}>
                                Inactive
                            </option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label for="date_from" class="form-label">
                            From Date
                        </label>

                        <input type="date"
                            name="date_from"
                            id="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-4">
                        <label for="date_to" class="form-label">
                            To Date
                        </label>

                        <input type="date"
                            name="date_to"
                            id="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}">
                    </div>

                    <div class="col-12">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Apply Filters
                        </button>

                        <a href="{{ route('manager.reports.instructors') }}"
                            class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Instructor register --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white">
            <h5 class="mb-0">Instructor Register and Workload</h5>
        </div>

        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-hover align-middle">

                    <thead class="table-light">
                        <tr>
                            <th>Instructor</th>
                            <th>Instruments</th>
                            <th>Status</th>
                            <th>Appointments</th>
                            <th>Appointment Hours</th>
                            <th>Programme Sessions</th>
                            <th>Programme Hours</th>
                            <th>Total Teaching Hours</th>
                            <th>Availability</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($instructors as $instructor)

                            <tr>
                                <td>
                                    <strong>
                                        {{ $instructor->first_name }}
                                        {{ $instructor->last_name }}
                                    </strong>

                                    <br>

                                    <small class="text-muted">
                                        {{ $instructor->email ?? 'No email' }}
                                    </small>
                                </td>

                                <td>
                                    @forelse($instructor->instruments as $instrument)
                                        <span class="badge bg-light text-dark border mb-1">
                                            {{ $instrument->name }}
                                        </span>
                                    @empty
                                        <span class="text-muted">
                                            None assigned
                                        </span>
                                    @endforelse
                                </td>

                                <td>
                                    @if($instructor->status === 'active')
                                        <span class="badge bg-success">
                                            Active
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    {{ $instructor->appointment_count }}
                                </td>

                                <td>
                                    {{ number_format($instructor->appointment_hours, 1) }}
                                </td>

                                <td>
                                    {{ $instructor->programme_session_count }}
                                </td>

                                <td>
                                    {{ number_format($instructor->programme_hours, 1) }}
                                </td>

                                <td>
                                    <strong>
                                        {{ number_format($instructor->total_teaching_hours, 1) }}
                                    </strong>
                                </td>

                                <td>
                                    <span class="text-success">
                                        {{ $instructor->available_slots }} available
                                    </span>

                                    <br>

                                    <span class="text-danger">
                                        {{ $instructor->unavailable_slots }} unavailable
                                    </span>
                                </td>

                                <td>
                                    <a href="{{ route('manager.instructors.show', $instructor) }}"
                                        class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">
                                    No instructors found matching the selected filters.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>
            </div>

            <div class="mt-3">
                <small class="text-muted">
                    Teaching hours are calculated from confirmed/completed
                    appointments and scheduled programme sessions.
                    Availability figures represent weekly availability slots.
                </small>
            </div>

        </div>
    </div>

</div>
@endsection
