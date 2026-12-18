@extends('layouts.dashboard')

@section('title', 'Attendance Report')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Attendance Report</h2>
            <p class="text-muted mb-0">
                Monitor student attendance across music lessons.
            </p>
        </div>

        <a href="{{ route('manager.reports.students') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left"></i> Back to Reports
        </a>
    </div>

    {{-- Attendance Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Records</p>
                    <h3 class="fw-bold">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Present</p>
                    <h3 class="fw-bold text-success">
                        {{ $stats['present'] }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Absent</p>
                    <h3 class="fw-bold text-danger">
                        {{ $stats['absent'] }}
                    </h3>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Not Recorded</p>
                    <h3 class="fw-bold text-warning">
                        {{ $stats['not_recorded'] }}
                    </h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Attendance Rate --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="text-muted mb-1">Attendance Rate</h6>
                    <h3 class="fw-bold mb-0">
                        {{ $stats['attendance_rate'] }}%
                    </h3>
                </div>

                <i class="bi bi-graph-up-arrow fs-1 text-primary"></i>
            </div>

            <div class="progress mt-3" style="height: 10px;">
                <div class="progress-bar"
                     role="progressbar"
                     style="width: {{ $stats['attendance_rate'] }}%;"
                     aria-valuenow="{{ $stats['attendance_rate'] }}"
                     aria-valuemin="0"
                     aria-valuemax="100">
                </div>
            </div>

            <small class="text-muted">
                Calculated from recorded attendance only (present and absent).
            </small>
        </div>
    </div>

    {{-- Filters --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">

            <form method="GET"
                  action="{{ route('manager.reports.attendance') }}">

                <div class="row g-3">

                    <div class="col-md-3">
                        <label class="form-label">Attendance Status</label>

                        <select name="attendance_status" class="form-select">
                            <option value="">All statuses</option>

                            <option value="present"
                                {{ request('attendance_status') === 'present' ? 'selected' : '' }}>
                                Present
                            </option>

                            <option value="absent"
                                {{ request('attendance_status') === 'absent' ? 'selected' : '' }}>
                                Absent
                            </option>

                            <option value="not_recorded"
                                {{ request('attendance_status') === 'not_recorded' ? 'selected' : '' }}>
                                Not Recorded
                            </option>
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Student</label>

                        <select name="student_id" class="form-select">
                            <option value="">All students</option>

                            @foreach($students as $student)
                                <option value="{{ $student->id }}"
                                    {{ request('student_id') == $student->id ? 'selected' : '' }}>
                                    {{ $student->first_name }} {{ $student->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Instructor</label>

                        <select name="instructor_id" class="form-select">
                            <option value="">All instructors</option>

                            @foreach($instructors as $instructor)
                                <option value="{{ $instructor->id }}"
                                    {{ request('instructor_id') == $instructor->id ? 'selected' : '' }}>
                                    {{ $instructor->first_name }} {{ $instructor->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Date From</label>

                        <input type="date"
                               name="date_from"
                               class="form-control"
                               value="{{ request('date_from') }}">
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Date To</label>

                        <input type="date"
                               name="date_to"
                               class="form-control"
                               value="{{ request('date_to') }}">
                    </div>

                    <div class="col-md-9 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-funnel"></i> Filter
                        </button>

                        <a href="{{ route('manager.reports.attendance') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>

        </div>
    </div>


    {{-- Attendance Register --}}
    <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Student Attendance Register</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Lesson Date</th>
                            <th>Time</th>
                            <th>Course</th>
                            <th>Student</th>
                            <th>Instructor(s)</th>
                            <th>Attendance</th>
                            <th>Notes</th>
                            <th>Marked At</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($appointments as $appointment)
                            @foreach($appointment->students as $student)

                                @php
                                    $attendanceStatus = $student->pivot->attendance_status;

                                    $statusClass = match($attendanceStatus) {
                                        'present' => 'success',
                                        'absent' => 'danger',
                                        default => 'warning',
                                    };
                                @endphp

                                <tr>
                                    <td>
                                        {{ $appointment->start_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        {{ $appointment->start_at->format('h:i A') }}
                                        -
                                        {{ $appointment->end_at->format('h:i A') }}
                                    </td>

                                    <td>
                                        {{ $appointment->course->name ?? 'N/A' }}
                                    </td>

                                    <td>
                                        {{ $student->first_name }}
                                        {{ $student->last_name }}
                                    </td>

                                    <td>
                                        @forelse($appointment->instructors as $instructor)
                                            <span class="d-block">
                                                {{ $instructor->first_name }}
                                                {{ $instructor->last_name }}
                                            </span>
                                        @empty
                                            <span class="text-muted">N/A</span>
                                        @endforelse
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $statusClass }}">
                                            {{ ucwords(str_replace('_', ' ', $attendanceStatus)) }}
                                        </span>
                                    </td>

                                    <td>
                                        {{ $student->pivot->attendance_notes ?: '—' }}
                                    </td>

                                    <td>
                                        @if($student->pivot->attendance_marked_at)
                                            {{ \Illuminate\Support\Carbon::parse($student->pivot->attendance_marked_at)->format('d M Y, h:i A') }}
                                        @else
                                            <span class="text-muted">—</span>
                                        @endif
                                    </td>
                                </tr>

                            @endforeach
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">
                                    No attendance records found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white">
            {{ $appointments->links() }}
        </div>
    </div>
</div>
@endsection


