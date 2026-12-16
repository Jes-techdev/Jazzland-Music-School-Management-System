@extends('layouts.dashboard')

@section('title', 'My Profile')

@section('content')

<div class="mb-4">
    <h2>My Profile</h2>
    <p class="text-muted mb-0">
        View your personal information and student account details.
    </p>
</div>

<div class="row g-4">

    {{-- Personal Information --}}
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-person-circle me-2"></i>
                    Personal Information
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="text-muted small">Student ID</label>
                    <div class="fw-semibold">
                        {{ $student->id }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">First Name</label>
                    <div class="fw-semibold">
                        {{ $student->first_name }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Last Name</label>
                    <div class="fw-semibold">
                        {{ $student->last_name }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Date of Birth</label>
                    <div class="fw-semibold">
                        {{ $student->date_of_birth
                            ? \Carbon\Carbon::parse($student->date_of_birth)->format('d M Y')
                            : 'Not provided' }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Gender</label>
                    <div class="fw-semibold">
                        {{ $student->gender
                            ? ucfirst($student->gender)
                            : 'Not provided' }}
                    </div>
                </div>

                <div>
                    <label class="text-muted small">Student Status</label>
                    <div>
                        <span class="badge bg-{{ $student->status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($student->status) }}
                        </span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    {{-- Account Information --}}
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white">
                <h5 class="mb-0">
                    <i class="bi bi-shield-lock me-2"></i>
                    Account Information
                </h5>
            </div>

            <div class="card-body">

                <div class="mb-3">
                    <label class="text-muted small">Username</label>
                    <div class="fw-semibold">
                        {{ $user->username ?? 'Not assigned' }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Email Address</label>
                    <div class="fw-semibold">
                        {{ $user->email ?? 'No email address registered' }}
                    </div>
                </div>

                <div class="mb-3">
                    <label class="text-muted small">Email Verification</label>
                    <div>
                        @if ($user->email_verified_at)
                            <span class="badge bg-success">Verified</span>
                        @else
                            <span class="badge bg-warning text-dark">Not Verified</span>
                        @endif
                    </div>
                </div>

                <div>
                    <label class="text-muted small">Portal Account Status</label>
                    <div>
                        <span class="badge bg-{{ $student->account_status === 'active' ? 'success' : 'secondary' }}">
                            {{ ucfirst($student->account_status) }}
                        </span>
                    </div>
                </div>


                <hr class="my-4">

                <h6 class="mb-3">Update Email Address</h6>

                @if (session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('student.profile.email.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            value="{{ old('email', $user->email) }}"
                            maxlength="255"
                            placeholder="Enter your email address"
                        >
                        <small class="text-muted">
                            You may leave this blank if you do not have a personal email address.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="current_password" class="form-label">
                            Current Password
                        </label>
                        <input
                            type="password"
                            name="current_password"
                            id="current_password"
                            class="form-control"
                            required
                            autocomplete="current-password"
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-envelope-check me-1"></i>
                        Update Email
                    </button>
                </form>

                
                <hr class="my-4">

                <h6 class="mb-3">Change Password</h6>

                <form method="POST" action="{{ route('student.profile.password.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="password_current" class="form-label">
                            Current Password
                        </label>
                        <input
                            type="password"
                            name="current_password"
                            id="password_current"
                            class="form-control"
                            required
                            autocomplete="current-password"
                        >
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">
                            New Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                        <small class="text-muted">
                            Your new password must contain at least 8 characters.
                        </small>
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">
                            Confirm New Password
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

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-shield-lock me-1"></i>
                        Change Password
                    </button>
                </form>

            </div>
        </div>
    </div>

</div>

@endsection
