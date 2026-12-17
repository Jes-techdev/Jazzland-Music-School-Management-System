@extends('layouts.dashboard')

@section('title', 'Programme Session Details')
@section('page-heading', 'Programme Session Details')

@section('content')

<div class="mb-4">
    <h4>Programme Session Details</h4>
    <p class="text-muted">
        View information about your enrolled programme session.
    </p>
</div>

<div class="content-card mb-4">

    <div class="mb-3">
        <h5 class="mb-1">
            {{ $session->programme?->title ?? 'Programme unavailable' }}
        </h5>

        <span class="badge bg-success">
            {{ ucfirst(str_replace('_', ' ', $session->status)) }}
        </span>
    </div>

    <hr>

    <h6 class="mb-3">Session Information</h6>

    <p>
        <strong>Course:</strong>
        {{ $session->course?->name ?? 'Course unavailable' }}
    </p>

    <p>
        <strong>Date:</strong>
        {{ $session->session_date->format('l, d F Y') }}
    </p>

    <p>
        <strong>Start time:</strong>
        {{ \Carbon\Carbon::parse($session->start_time)->format('h:i A') }}
    </p>

    <p>
        <strong>End time:</strong>
        {{ \Carbon\Carbon::parse($session->end_time)->format('h:i A') }}
    </p>

    <p>
        <strong>Instructor:</strong>
        @if($session->instructor)
            {{ $session->instructor->first_name }}
            {{ $session->instructor->last_name }}
        @else
            Not yet assigned
        @endif
    </p>

    <p>
        <strong>Location:</strong>
        {{ $session->location ?: 'To be confirmed' }}
    </p>

</div>

<div class="d-flex gap-2 flex-wrap">
    <a href="{{ route('student.programmes.index') }}"
       class="btn btn-outline-secondary">
        Back to My Programmes
    </a>

    <a href="{{ route('student.calendar') }}"
       class="btn btn-outline-primary">
        Back to Calendar
    </a>
</div>

@endsection
