@extends('layouts.dashboard')

@section('title', 'Student Account Activation')

@section('content')

<div class="container py-4">

    <div class="mb-4">
        <h2>Student Account Activation</h2>
        <p class="text-muted">
            Help the student securely activate their portal account.
        </p>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">

            <h5 class="mb-3">
                {{ $student->first_name }} {{ $student->last_name }}
            </h5>

            <div class="mb-3">
                <label class="form-label fw-bold">Student Username</label>
                <input
                    type="text"
                    class="form-control"
                    value="{{ $student->user->username }}"
                    readonly
                >
            </div>

            <div class="alert alert-info">
                <strong>Instructions for the manager</strong>
                <ol class="mb-0 mt-2">
                    <li>Open the activation link below on a private school computer.</li>
                    <li>Hand the computer to the student.</li>
                    <li>Allow the student to enter and confirm their own password privately.</li>
                    <li>Do not ask the student to disclose their password.</li>
                </ol>
            </div>

            <div class="mb-3">
                <label for="activation_url" class="form-label fw-bold">
                    Temporary Activation Link
                </label>

                <div class="input-group">
                    <input
                        type="text"
                        id="activation_url"
                        class="form-control"
                        value="{{ $activationUrl }}"
                        readonly
                    >

                    <button
                        type="button"
                        class="btn btn-outline-primary"
                        onclick="navigator.clipboard.writeText(document.getElementById('activation_url').value)"
                    >
                        <i class="bi bi-clipboard"></i>
                        Copy
                    </button>
                </div>

                <small class="text-muted">
                    This link expires after 30 minutes and can only activate a pending account.
                </small>
            </div>

            <div class="d-flex gap-2">
                <a
                    href="{{ route('manager.students.show', $student) }}"
                    class="btn btn-outline-secondary"
                >
                    Back to Student Record
                </a>
            </div>

        </div>
    </div>

</div>

@endsection
