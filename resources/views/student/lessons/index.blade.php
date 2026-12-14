@extends('layouts.dashboard')

@section('title', 'My Lessons')
@section('page-heading', 'My Lessons')

@section('content')

<div class="mb-4">
    <h4>My Lessons</h4>
    <p class="text-muted">
        View your upcoming lessons, pending bookings and previous lessons.
    </p>
</div>

{{-- Upcoming Lessons --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Upcoming Lessons</h5>
        <span class="badge bg-success">
            {{ $upcomingLessons->count() }}
        </span>
    </div>

    @forelse($upcomingLessons as $lesson)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">
                        {{ $lesson->course?->name ?? 'Course unavailable' }}
                    </h6>

                    <span class="badge bg-success">Confirmed</span>
                    <span class="badge bg-secondary">
                        {{ ucfirst($lesson->appointment_type) }} lesson
                    </span>
                </div>

                <div class="text-muted small">
                    {{ $lesson->start_at->format('D, d M Y') }}
                </div>
            </div>

            <hr>

            <p class="mb-1">
                <strong>Time:</strong>
                {{ $lesson->start_at->format('h:i A') }}
                –
                {{ $lesson->end_at->format('h:i A') }}
            </p>

            <p class="mb-1">
                <strong>Instructor(s):</strong>
                @forelse($lesson->instructors as $instructor)
                    {{ $instructor->first_name }} {{ $instructor->last_name }}@if(!$loop->last), @endif
                @empty
                    Not yet assigned
                @endforelse
            </p>

            <p class="mb-0">
                <strong>Location:</strong>
                {{ $lesson->location ?: 'To be confirmed' }}
            </p>
        </div>
    @empty
        <p class="text-muted mb-0">
            You currently have no upcoming confirmed lessons.
        </p>
    @endforelse
</div>

{{-- Pending Lessons --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Pending Lessons</h5>
        <span class="badge bg-warning text-dark">
            {{ $pendingLessons->count() }}
        </span>
    </div>

    @forelse($pendingLessons as $lesson)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">
                        {{ $lesson->course?->name ?? 'Course unavailable' }}
                    </h6>

                    <span class="badge bg-warning text-dark">Awaiting confirmation</span>
                    <span class="badge bg-secondary">
                        {{ ucfirst($lesson->appointment_type) }} lesson
                    </span>
                </div>

                <div class="text-muted small">
                    {{ $lesson->start_at->format('D, d M Y') }}
                </div>
            </div>

            <hr>

            <p class="mb-1">
                <strong>Time:</strong>
                {{ $lesson->start_at->format('h:i A') }}
                –
                {{ $lesson->end_at->format('h:i A') }}
            </p>

            <p class="mb-1">
                <strong>Instructor(s):</strong>
                @forelse($lesson->instructors as $instructor)
                    {{ $instructor->first_name }} {{ $instructor->last_name }}@if(!$loop->last), @endif
                @empty
                    Not yet assigned
                @endforelse
            </p>

            <p class="mb-0">
                <strong>Location:</strong>
                {{ $lesson->location ?: 'To be confirmed' }}
            </p>
        </div>
    @empty
        <p class="text-muted mb-0">
            You have no pending lessons.
        </p>
    @endforelse
</div>

{{-- Past Lessons --}}
<div class="content-card mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">Past Lessons</h5>
        <span class="badge bg-secondary">
            {{ $pastLessons->count() }}
        </span>
    </div>

    @forelse($pastLessons as $lesson)
        <div class="border rounded p-3 mb-3">
            <div class="d-flex justify-content-between flex-wrap gap-2">
                <div>
                    <h6 class="mb-1">
                        {{ $lesson->course?->name ?? 'Course unavailable' }}
                    </h6>

                    <span class="badge bg-secondary">
                        {{ ucfirst(str_replace('_', ' ', $lesson->status)) }}
                    </span>

                    <span class="badge bg-light text-dark">
                        {{ ucfirst($lesson->appointment_type) }} lesson
                    </span>
                </div>

                <div class="text-muted small">
                    {{ $lesson->start_at->format('D, d M Y') }}
                </div>
            </div>

            <hr>

            <p class="mb-1">
                <strong>Time:</strong>
                {{ $lesson->start_at->format('h:i A') }}
                –
                {{ $lesson->end_at->format('h:i A') }}
            </p>

            <p class="mb-1">
                <strong>Instructor(s):</strong>
                @forelse($lesson->instructors as $instructor)
                    {{ $instructor->first_name }} {{ $instructor->last_name }}@if(!$loop->last), @endif
                @empty
                    Not recorded
                @endforelse
            </p>

            <p class="mb-1">
                <strong>Attendance:</strong>
                {{ $lesson->pivot->attendance_status
                    ? ucfirst(str_replace('_', ' ', $lesson->pivot->attendance_status))
                    : 'Not recorded' }}
            </p>

            @if($lesson->pivot->attendance_notes)
                <p class="mb-0">
                    <strong>Attendance notes:</strong>
                    {{ $lesson->pivot->attendance_notes }}
                </p>
            @endif
        </div>
    @empty
        <p class="text-muted mb-0">
            You have no past lessons recorded.
        </p>
    @endforelse
</div>

<div class="mt-3">
    <a href="{{ route('student.dashboard') }}" class="btn btn-outline-secondary">
        Back to Dashboard
    </a>
</div>

@endsection