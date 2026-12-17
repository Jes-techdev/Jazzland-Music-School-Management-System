@extends('layouts.dashboard')

@section('page-heading', 'Lesson Request Details')

@section('content')
<div class="container py-5">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2>Lesson Request Details</h2>
            <p class="text-muted mb-0">
                Review your booking request and its current status.
            </p>
        </div>

        <a href="{{ route('student.appointments.index') }}"
           class="btn btn-outline-secondary">
            Back to My Requests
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

    @php
        $statusClasses = [
            'pending' => 'warning',
            'confirmed' => 'success',
            'completed' => 'primary',
            'cancelled' => 'secondary',
            'no_show' => 'danger',
        ];
    @endphp

    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white">
            <h5 class="mb-0">Request Information</h5>
        </div>

        <div class="card-body">

            <div class="row mb-3">
                <div class="col-md-6">
                    <strong>Course</strong>
                    <p>{{ $appointment->course->name ?? 'Course unavailable' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Lesson Type</strong>
                    <p>{{ ucfirst($appointment->appointment_type) }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Date</strong>
                    <p>{{ $appointment->start_at->format('d M Y') }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Time</strong>
                    <p>
                        {{ $appointment->start_at->format('h:i A') }}
                        –
                        {{ $appointment->end_at->format('h:i A') }}
                    </p>
                </div>

                <div class="col-md-6">
                    <strong>Status</strong>
                    <p>
                        <span class="badge bg-{{ $statusClasses[$appointment->status] ?? 'secondary' }}">
                            {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
                        </span>
                    </p>
                </div>

                <div class="col-md-6">
                    <strong>Location</strong>
                    <p>{{ $appointment->location ?? 'To be confirmed by the school' }}</p>
                </div>

                <div class="col-md-6">
                    <strong>Assigned Instructor(s)</strong>

                    @forelse($appointment->instructors as $instructor)
                        <p class="mb-1">
                            {{ $instructor->first_name ?? 'Instructor' }}
                            {{ $instructor->last_name ?? '' }}
                        </p>
                    @empty
                        <p class="text-muted">Not yet assigned</p>
                    @endforelse
                </div>

                <div class="col-md-6">
                    <strong>Capacity</strong>
                    <p>{{ $appointment->capacity ?? 'Not specified' }}</p>
                </div>
            </div>

            <hr>

            <strong>Additional Notes</strong>

            <p>
                {{ $appointment->notes ?: 'No additional notes provided.' }}
            </p>

            @if($appointment->cancellation_reason)
                <hr>

                <strong>Cancellation Reason</strong>

                <p>{{ $appointment->cancellation_reason }}</p>
            @endif

        </div>
    </div>

    @if($appointment->status === 'pending' && $appointment->start_at->isFuture())
        <div class="card shadow-sm mb-4">
            <div class="card-body">

                <h5>Cancel Request</h5>

                <p class="text-muted">
                    You may cancel this request while it is still awaiting
                    manager approval.
                </p>

                <form method="POST"
                      action="{{ route('student.appointments.cancel', $appointment) }}"
                      onsubmit="return confirm('Are you sure you want to cancel this lesson request?');">

                    @csrf

                    <div class="mb-3">
                        <label class="form-label">
                            Reason for cancellation (Optional)
                        </label>

                        <textarea name="cancellation_reason"
                                  class="form-control"
                                  rows="2">{{ old('cancellation_reason') }}</textarea>

                        @error('cancellation_reason')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-danger">
                        Cancel Lesson Request
                    </button>

                </form>

            </div>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-header bg-white">
            <h5 class="mb-0">Request History</h5>
        </div>

        <div class="card-body">

            @forelse($appointment->history as $history)
                <div class="border-bottom pb-3 mb-3">

                    <strong>
                        {{ ucfirst(str_replace('_', ' ', $history->action)) }}
                    </strong>

                    <p class="mb-1 text-muted">
                        {{ $history->created_at->format('d M Y, h:i A') }}
                    </p>

                    <p class="mb-1">
                        {{ $history->notes ?? 'No additional information.' }}
                    </p>

                    <small class="text-muted">
                        Recorded by:
                        {{ $history->user->name ?? 'System' }}
                    </small>

                    @if($history->old_status || $history->new_status)
                        <div class="small text-muted mt-1">
                            {{ $history->old_status
                                ? ucfirst(str_replace('_', ' ', $history->old_status))
                                : 'New' }}
                            →
                            {{ $history->new_status
                                ? ucfirst(str_replace('_', ' ', $history->new_status))
                                : 'Not specified' }}
                        </div>
                    @endif

                </div>
            @empty
                <p class="text-muted mb-0">
                    No request history is available.
                </p>
            @endforelse

        </div>
    </div>

</div>
@endsection
