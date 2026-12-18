@extends('layouts.dashboard')

@section('title', 'Appointment Report')

@section('content')
<div class="container-fluid py-4">

    {{-- Page heading --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Appointment Report</h2>
            <p class="text-muted mb-0">
                Overview of lesson bookings, scheduling and appointment outcomes.
            </p>
        </div>

        <a href="{{ route('manager.appointments.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-calendar-check me-1"></i> Manage Appointments
        </a>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Appointments</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pending Appointments</p>
                    <h3 class="fw-bold text-warning mb-0">{{ $stats['pending'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Confirmed Appointments</p>
                    <h3 class="fw-bold text-primary mb-0">{{ $stats['confirmed'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Completed Appointments</p>
                    <h3 class="fw-bold text-success mb-0">{{ $stats['completed'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Cancelled Appointments</p>
                    <h3 class="fw-bold text-secondary mb-0">{{ $stats['cancelled'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">No-Show Appointments</p>
                    <h3 class="fw-bold text-danger mb-0">{{ $stats['no_show'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Lesson type summary --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Individual Lessons</p>
                    <h4 class="fw-bold mb-0">{{ $stats['individual'] }}</h4>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Group Lessons</p>
                    <h4 class="fw-bold mb-0">{{ $stats['group'] }}</h4>
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('manager.reports.appointments') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-3">
                    <label for="date_from" class="form-label">From Date</label>
                    <input type="date"
                           name="date_from"
                           id="date_from"
                           class="form-control"
                           value="{{ request('date_from') }}">
                </div>

                <div class="col-md-3">
                    <label for="date_to" class="form-label">To Date</label>
                    <input type="date"
                           name="date_to"
                           id="date_to"
                           class="form-control"
                           value="{{ request('date_to') }}">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">Appointment Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All statuses</option>

                        @foreach([
                            'pending' => 'Pending',
                            'confirmed' => 'Confirmed',
                            'completed' => 'Completed',
                            'cancelled' => 'Cancelled',
                            'no_show' => 'No Show',
                        ] as $value => $label)
                            <option value="{{ $value }}"
                                @selected(request('status') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="appointment_type" class="form-label">
                        Lesson Type
                    </label>
                    <select name="appointment_type"
                            id="appointment_type"
                            class="form-select">

                        <option value="">All lesson types</option>

                        <option value="individual"
                            @selected(request('appointment_type') === 'individual')>
                            Individual
                        </option>

                        <option value="group"
                            @selected(request('appointment_type') === 'group')>
                            Group
                        </option>
                    </select>
                </div>

                <div class="col-12 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i> Apply Filters
                    </button>

                    <a href="{{ route('manager.reports.appointments') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Appointment register --}}
    <div class="card border-0 shadow-sm">

        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Appointment Register</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Course</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Lesson Type</th>
                            <th>Students</th>
                            <th>Instructors</th>
                            <th>Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($appointments as $appointment)

                            <tr>
                                <td class="fw-semibold">
                                    {{ $appointment->course?->name ?? '—' }}
                                </td>

                                <td>
                                    {{ $appointment->start_at->format('d M Y') }}
                                </td>

                                <td>
                                    {{ $appointment->start_at->format('h:i A') }}
                                    –
                                    {{ $appointment->end_at->format('h:i A') }}
                                </td>

                                <td>
                                    <span class="badge bg-info text-dark">
                                        {{ ucfirst($appointment->appointment_type) }}
                                    </span>
                                </td>

                                <td>
                                    @forelse($appointment->students as $student)
                                        <div>
                                            {{ $student->first_name }}
                                            {{ $student->last_name }}
                                        </div>
                                    @empty
                                        —
                                    @endforelse
                                </td>

                                <td>
                                    @forelse($appointment->instructors as $instructor)
                                        <div>
                                            {{ $instructor->first_name }}
                                            {{ $instructor->last_name }}
                                        </div>
                                    @empty
                                        —
                                    @endforelse
                                </td>

                                <td>
                                    @php
                                        $statusColors = [
                                            'pending' => 'warning',
                                            'confirmed' => 'primary',
                                            'completed' => 'success',
                                            'cancelled' => 'secondary',
                                            'no_show' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusColors[$appointment->status] ?? 'secondary' }}">
                                        {{ ucwords(str_replace('_', ' ', $appointment->status)) }}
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
                                <td colspan="8"
                                    class="text-center py-4 text-muted">
                                    No appointments found for the selected filters.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>
        </div>

        @if($appointments->hasPages())
            <div class="card-footer bg-white">
                {{ $appointments->links() }}
            </div>
        @endif

    </div>

</div>
@endsection
