@extends('layouts.dashboard')

@section('content')
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="mb-1">Programmes Report</h4>
            <p class="text-muted mb-0">Programme enrolments, capacity and scheduled sessions.</p>
        </div>
    </div>

    {{-- Summary Cards --}}
    <div class="row g-3 mb-4">

        <div class="col-md-4 col-lg-2">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Total Programmes</p>
                    <h3>{{ $stats['total'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Published</p>
                    <h3>{{ $stats['published'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Ongoing</p>
                    <h3>{{ $stats['ongoing'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Completed</p>
                    <h3>{{ $stats['completed'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Confirmed / Completed Enrolments</p>
                    <h3>{{ $stats['confirmed_enrolments'] }}</h3>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-lg-2">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <p class="text-muted mb-1">Pending Requests</p>
                    <h3>{{ $stats['pending_enrolments'] }}</h3>
                </div>
            </div>
        </div>

    </div>

    {{-- Filters --}}
    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('manager.reports.programmes') }}">
                <div class="row g-3 align-items-end">

                    <div class="col-md-4">
                        <label for="status" class="form-label">Programme Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="">All Statuses</option>
                            @foreach (['draft', 'published', 'ongoing', 'completed', 'cancelled'] as $status)
                                <option value="{{ $status }}" @selected(request('status') === $status)>
                                    {{ ucfirst($status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label for="date_from" class="form-label">Start Date From</label>
                        <input
                            type="date"
                            name="date_from"
                            id="date_from"
                            class="form-control"
                            value="{{ request('date_from') }}"
                        >
                    </div>

                    <div class="col-md-3">
                        <label for="date_to" class="form-label">Start Date To</label>
                        <input
                            type="date"
                            name="date_to"
                            id="date_to"
                            class="form-control"
                            value="{{ request('date_to') }}"
                        >
                    </div>

                    <div class="col-md-2 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            Filter
                        </button>

                        <a href="{{ route('manager.reports.programmes') }}"
                           class="btn btn-outline-secondary">
                            Reset
                        </a>
                    </div>

                </div>
            </form>
        </div>
    </div>

    {{-- Programme Register --}}
    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Programme Register</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Programme</th>
                            <th>Dates</th>
                            <th>Status</th>
                            <th>Capacity</th>
                            <th>Confirmed / Completed</th>
                            <th>Pending</th>
                            <th>Available Spaces</th>
                            <th>Scheduled Sessions</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($programmes as $programme)
                            <tr>
                                <td>
                                    <strong>{{ $programme->title }}</strong>
                                </td>

                                <td>
                                    {{ $programme->start_date?->format('d M Y') ?? '—' }}
                                    <br>
                                    <small class="text-muted">
                                        to {{ $programme->end_date?->format('d M Y') ?? '—' }}
                                    </small>
                                </td>

                                <td>
                                    @php
                                        $statusClasses = [
                                            'draft' => 'warning',
                                            'published' => 'primary',
                                            'ongoing' => 'success',
                                            'completed' => 'secondary',
                                            'cancelled' => 'danger',
                                        ];
                                    @endphp

                                    <span class="badge bg-{{ $statusClasses[$programme->status] ?? 'secondary' }}">
                                        {{ ucfirst($programme->status) }}
                                    </span>
                                </td>

                                <td>
                                    {{ $programme->capacity ?? 'Unlimited' }}
                                </td>

                                <td>
                                    {{ $programme->confirmed_enrolments_count }}
                                </td>

                                <td>
                                    {{ $programme->pending_enrolments_count }}
                                </td>

                                <td>
                                    {{ $programme->available_spaces ?? 'Unlimited' }}
                                </td>

                                <td>
                                    {{ $programme->scheduled_sessions_count }}
                                </td>

                                <td>
                                    <a href="{{ route('manager.programmes.show', $programme) }}"
                                       class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center text-muted py-4">
                                    No programmes found matching your filters.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $programmes->links() }}
            </div>
        </div>
    </div>

</div>
@endsection
