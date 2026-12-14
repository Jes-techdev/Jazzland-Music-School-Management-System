@extends('layouts.dashboard')

@section('title', 'Student Account Setup')

@section('content')
<div class="container py-4">

    <div class="mb-4">
        <h2>Student Account Setup</h2>
        <p class="text-muted">
            Complete the initial password setup for this student's portal account.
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

            @if($student->user->email)
                <div class="mb-3">
                    <label class="form-label fw-bold">Email Address</label>
                    <input
                        type="text"
                        class="form-control"
                        value="{{ $student->user->email }}"
                        readonly
                    >
                </div>
            @endif

            <div class="alert alert-info">
                Ask the student to enter their own password.
                The password should remain private and should not be shared
                with the manager.
            </div>

            <form
                method="POST"
                action="{{ route('manager.students.complete-account-setup', $student) }}"
            >
                @csrf

                <div class="mb-3">
                    <label for="password" class="form-label">
                        New Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        id="password"
                        class="form-control @error('password') is-invalid @enderror"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >

                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        Confirm Password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        id="password_confirmation"
                        class="form-control"
                        required
                        minlength="8"
                        autocomplete="new-password"
                    >
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary">
                        Complete Account Setup
                    </button>

                    <a
                        href="{{ route('manager.students.show', $student) }}"
                        class="btn btn-outline-secondary"
                    >
                        Cancel
                    </a>
                </div>

            </form>

        </div>
    </div>

</div>
@endsection
