@extends('layouts.dashboard')

@section('page-heading', 'My Lesson Requests')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>My Lesson Requests</h2>
            <p class="text-muted mb-0">
                View and manage your lesson booking requests.
            </p>
        </div>

        <a href="{{ route('student.appointments.create') }}"
           class="btn btn-primary">
            Request a Lesson
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">

            @if($appointments->isEmpty())
                <div class="text-center py-5">
                    <h5>No lesson requests yet</h5>

                    <p class="text-muted">
                        You haven't submitted any lesson booking requests.
                    </p>

                    <a href="{{ route('student.appointments.create') }}"
                       class="btn btn-primary">
                        Request Your First Lesson
                    </a>
                </div>
            @else

                <div class="table-responsive">
                    <table class="table table-hover align-middle">

                        <thead>
                            <tr>
                                <th>Course</th>
                                <th>Lesson Type</th>
                                <th>Preferred Date</th>
                                <th>Start Time</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>

                        <tbody>
                            @foreach($appointments as $appointment)

                                @php
                                    $statusClasses = [
                                        'pending' => 'warning',
                                        'confirmed' => 'success',
                                        'completed' => 'primary',
                                        'cancelled' => 'secondary',
                                        'no_show' => 'danger',
                                    ];
                                @endphp

                                <tr>
                                    <td>
                                        {{ $appointment->course->name ?? 'Course unavailable' }}
                                    </td>

                                    <td>
                                        {{ ucfirst($appointment->appointment_type) }}
                                    </td>

                                    <td>
                                        {{ $appointment->start_at->format('d M Y') }}
                                    </td>

                                    <td>
                                        {{ $appointment->start_at->format('h:i A') }}
                                    </td>

                                    <td>
                                        <span class="badge bg-{{ $statusClasses[$appointment->status] ?? 'secondary' }}">
                                            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                                        </span>
                                    </td>

                                    <td>
                                        <a href="{{ route('student.appointments.show', $appointment) }}"
                                           class="btn btn-sm btn-outline-primary">
                                            View
                                        </a>
                                    </td>
                                </tr>

                            @endforeach
                        </tbody>

                    </table>
                </div>

                {{ $appointments->links() }}

            @endif

        </div>
    </div>

</div>
@endsection
