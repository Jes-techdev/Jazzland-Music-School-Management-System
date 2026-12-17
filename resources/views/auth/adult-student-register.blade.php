@extends('layouts.public')

@section('title', 'Adult Student Registration')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <h2 class="fw-bold mb-2">Adult Student Registration</h2>

                    <p class="text-muted mb-4">
                        Register independently for music lessons at
                        Jazzland Music School.
                    </p>

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST"
                          action="{{ route('adult-student.register.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="first_name" class="form-label">
                                    First Name
                                </label>

                                <input
                                    type="text"
                                    name="first_name"
                                    id="first_name"
                                    class="form-control"
                                    value="{{ old('first_name') }}"
                                    required
                                    maxlength="100"
                                >
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="last_name" class="form-label">
                                    Last Name
                                </label>

                                <input
                                    type="text"
                                    name="last_name"
                                    id="last_name"
                                    class="form-control"
                                    value="{{ old('last_name') }}"
                                    required
                                    maxlength="100"
                                >
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="date_of_birth" class="form-label">
                                Date of Birth
                            </label>

                            <input
                                type="date"
                                name="date_of_birth"
                                id="date_of_birth"
                                class="form-control"
                                value="{{ old('date_of_birth') }}"
                                max="{{ now()->toDateString() }}"
                                required
                            >
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email Address
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email') }}"
                                required
                                maxlength="255"
                            >
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Create Password
                            </label>

                            <input
                                type="password"
                                name="password"
                                id="password"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >

                            <small class="text-muted">
                                Use at least 8 characters.
                            </small>
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation"
                                   class="form-label">
                                Confirm Password
                            </label>

                            <input
                                type="password"
                                name="password_confirmation"
                                id="password_confirmation"
                                class="form-control"
                                required
                                autocomplete="new-password"
                            >
                        </div>

                        <div class="form-check mb-3">
                            <input
                                type="checkbox"
                                name="age_confirmation"
                                id="age_confirmation"
                                value="1"
                                class="form-check-input"
                                {{ old('age_confirmation') ? 'checked' : '' }}
                                required
                            >

                            <label for="age_confirmation"
                                   class="form-check-label">
                                I confirm that I am at least 18 years old
                                and that the information I have provided
                                is accurate.
                            </label>
                        </div>

                        <div class="alert alert-info small">
                            By registering, you consent to the creation
                            and use of your student account to access
                            Jazzland's student portal and manage your
                            music lessons.
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Register as an Adult Student
                        </button>
                    </form>

                    <div class="text-center mt-4">
                        <a href="{{ route('login') }}">
                            Already have an account? Log in
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
