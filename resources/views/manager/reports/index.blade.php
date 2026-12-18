
@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="mb-4">
        <h4 class="mb-1">Reports Dashboard</h4>
        <p class="text-muted mb-0">
            Select a report to view and analyse school records.
        </p>
    </div>

    <div class="row g-4">

        {{-- Student Report --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="mb-3 text-primary">
                        <i class="bi bi-people fs-2"></i>
                    </div>
                    <h5>Student Report</h5>
                    <p class="text-muted">
                        View student records, account statuses and guardian information.
                    </p>
                    <a href="{{ route('manager.reports.students') }}"
                       class="btn btn-outline-primary">
                        Open Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Appointment Report --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="mb-3 text-primary">
                        <i class="bi bi-calendar-check fs-2"></i>
                    </div>
                    <h5>Appointment Report</h5>
                    <p class="text-muted">
                        Review lesson appointments, booking statuses and lesson types.
                    </p>
                    <a href="{{ route('manager.reports.appointments') }}"
                       class="btn btn-outline-primary">
                        Open Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Attendance Report --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="mb-3 text-primary">
                        <i class="bi bi-clipboard-check fs-2"></i>
                    </div>
                    <h5>Attendance Report</h5>
                    <p class="text-muted">
                        Monitor student attendance, absences and attendance rates.
                    </p>
                    <a href="{{ route('manager.reports.attendance') }}"
                       class="btn btn-outline-primary">
                        Open Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Instructor Report --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="mb-3 text-primary">
                        <i class="bi bi-person-workspace fs-2"></i>
                    </div>
                    <h5>Instructor Report</h5>
                    <p class="text-muted">
                        Review instructor workloads, teaching hours and availability.
                    </p>
                    <a href="{{ route('manager.reports.instructors') }}"
                       class="btn btn-outline-primary">
                        Open Report
                    </a>
                </div>
            </div>
        </div>

        {{-- Programme Report --}}
        <div class="col-md-6 col-lg-4">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="mb-3 text-primary">
                        <i class="bi bi-music-note-list fs-2"></i>
                    </div>
                    <h5>Programme Report</h5>
                    <p class="text-muted">
                        Monitor programme enrolments, capacity and scheduled sessions.
                    </p>
                    <a href="{{ route('manager.reports.programmes') }}"
                       class="btn btn-outline-primary">
                        Open Report
                    </a>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
