@extends('layouts.dashboard')

@section('title', 'Student Report')

@section('content')
<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="fw-bold mb-1">Student Report</h2>
            <p class="text-muted mb-0">
                Overview of student records and portal account statuses.
            </p>
        </div>

        <a href="{{ route('manager.students.index') }}"
           class="btn btn-outline-secondary">
            <i class="bi bi-people me-1"></i> Manage Students
        </a>
    </div>

    {{-- Summary cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Students</p>
                    <h3 class="fw-bold mb-0">{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Active Students</p>
                    <h3 class="fw-bold text-success mb-0">{{ $stats['active'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Inactive Students</p>
                    <h3 class="fw-bold text-secondary mb-0">{{ $stats['inactive'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pending Portal Accounts</p>
                    <h3 class="fw-bold text-warning mb-0">{{ $stats['pending_accounts'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Active Portal Accounts</p>
                    <h3 class="fw-bold text-success mb-0">{{ $stats['active_accounts'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-4">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Suspended Portal Accounts</p>
                    <h3 class="fw-bold text-danger mb-0">{{ $stats['suspended_accounts'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form method="GET"
                  action="{{ route('manager.reports.students') }}"
                  class="row g-3 align-items-end">

                <div class="col-md-4">
                    <label for="status" class="form-label">Student Status</label>
                    <select name="status" id="status" class="form-select">
                        <option value="">All student statuses</option>
                        <option value="active" @selected(request('status') === 'active')>
                            Active
                        </option>
                        <option value="inactive" @selected(request('status') === 'inactive')>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label for="account_status" class="form-label">
                        Portal Account Status
                    </label>
                    <select name="account_status"
                            id="account_status"
                            class="form-select">

                        <option value="">All account statuses</option>
                        <option value="pending" @selected(request('account_status') === 'pending')>
                            Pending
                        </option>
                        <option value="active" @selected(request('account_status') === 'active')>
                            Active
                        </option>
                        <option value="suspended" @selected(request('account_status') === 'suspended')>
                            Suspended
                        </option>
                    </select>
                </div>

                <div class="col-md-4 d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-funnel me-1"></i> Apply Filters
                    </button>

                    <a href="{{ route('manager.reports.students') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>
                </div>

            </form>
        </div>
    </div>

    {{-- Student register --}}
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="fw-bold mb-0">Student Register</h5>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th>Student</th>
                            <th>Date of Birth</th>
                            <th>Gender</th>
                            <th>Student Status</th>
                            <th>Portal Account</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($students as $student)
                            <tr>
                                <td class="fw-semibold">
                                    {{ $student->first_name }} {{ $student->last_name }}
                                </td>

                                <td>
                                    {{ $student->date_of_birth
                                        ? $student->date_of_birth->format('d M Y')
                                        : '—' }}
                                </td>

                                <td>
                                    {{ $student->gender ?? '—' }}
                                </td>

                                <td>
                                    @if($student->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($student->status) }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    @php
                                        $accountStatus = $student->account_status;
                                    @endphp

                                    @if($accountStatus === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($accountStatus === 'pending')
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @elseif($accountStatus === 'suspended')
                                        <span class="badge bg-danger">Suspended</span>
                                    @else
                                        <span class="badge bg-secondary">
                                            {{ ucfirst($accountStatus ?? 'Not set') }}
                                        </span>
                                    @endif
                                </td>

                                <td>
                                    <a href="{{ route('manager.students.show', $student) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">
                                    No student records found for the selected filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        @if($students->hasPages())
            <div class="card-footer bg-white">
                {{ $students->links() }}
            </div>
        @endif
    </div>

</div>
@endsection
