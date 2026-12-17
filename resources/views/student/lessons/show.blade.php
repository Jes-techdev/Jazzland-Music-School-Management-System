@extends('layouts.dashboard')

@section('title', 'Lesson Details')
@section('page-heading', 'Lesson Details')

@section('content')

<div class="mb-4">
    <h4>Lesson Details</h4>
    <p class="text-muted">
        View information about your scheduled lesson.
    </p>
</div>

<div class="content-card mb-4">

    <div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
        <div>
            <h5 class="mb-1">
                {{ $appointment->course?->name ?? 'Course unavailable' }}
            </h5>

            <span class="badge
                @if($appointment->status === 'confirmed') bg-success
                @elseif($appointment->status === 'pending') bg-warning text-dark
                @elseif($appointment->status === 'completed') bg-primary
                @elseif($appointment->status === 'cancelled') bg-danger
                @else bg-secondary
                @endif">
                {{ ucfirst(str_replace('_', ' ', $appointment->status)) }}
            </span>

            <span class="badge bg-light text-dark">
                {{ ucfirst($appointment->appointment_type) }} lesson
            </span>
        </div>
    </div>

    <hr>

    <h6 class="mb-3">Schedule</h6>

    <p>
        <strong>Date:</strong>
        {{ $appointment->start_at->format('l, d F Y') }}
    </p>

    <p>
        <strong>Start time:</strong>
        {{ $appointment->start_at->format('h:i A') }}
    </p>

    <p>
        <strong>End time:</strong>
        {{ $appointment->end_at->format('h:i A') }}
    </p>

    <hr>

    <h6 class="mb-3">Lesson Information</h6>

    <p>
        <strong>Instructor(s):</strong>
        @forelse($appointment->instructors as $instructor)
            {{ $instructor->first_name }} {{ $instructor->last_name }}@if(!$loop->last), @endif
        @empty
            Not yet assigned
        @endforelse
    </p>

    <p>
        <strong>Location:</strong>
        {{ $appointment->location ?: 'To be confirmed' }}
    </p>

    <p>
        <strong>Lesson type:</strong>
        {{ ucfirst($appointment->appointment_type) }}
    </p>

    @if($appointment->notes)
        <p>
            <strong>Additional notes:</strong>
            {{ $appointment->notes }}
        </p>
    @endif

    @if($appointment->status === 'completed')
        <hr>

        <h6 class="mb-3">Attendance</h6>

        <p>
            <strong>Attendance status:</strong>
            {{ $appointment->pivot->attendance_status
                ? ucfirst(str_replace('_', ' ', $appointment->pivot->attendance_status))
                : 'Not recorded' }}
        </p>

        @if($appointment->pivot->attendance_notes)
            <p>
                <strong>Attendance notes:</strong>
                {{ $appointment->pivot->attendance_notes }}
            </p>
        @endif
    @endif

</div>

<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('student.lessons.index') }}"
       class="btn btn-outline-secondary">
        Back to My Lessons
    </a>

    <a href="{{ route('student.calendar') }}"
       class="btn btn-outline-primary">
        Back to Calendar
    </a>
</div>

@endsection
