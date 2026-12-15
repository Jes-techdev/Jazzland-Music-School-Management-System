@extends('layouts.public')

@section('title', 'Activate Student Account')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-body p-4">

                    <div class="text-center mb-4">
                        <i class="bi bi-music-note-beamed fs-1 text-primary"></i>
                        <h3 class="mt-2">Activate Your Student Account</h3>
                        <p class="text-muted">
                            Welcome to Jazzland Music School.
                        </p>
                    </div>

                    <div class="alert alert-info">
                        <strong>Student:</strong>
                        {{ $student->first_name }} {{ $student->last_name }}
                        <br>
                        <strong>Username:</strong>
                        {{ $student->user->username }}
                    </div>

                    <p>
                        Create a personal password to access your student portal.
                        Keep your password private.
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

                    <form method="POST" action="{{ $activationUrl }}">

                        @csrf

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
                                minlength="8"
                                autocomplete="new-password"
                            >
                        </div>

                        <div class="mb-4">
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

                        <button type="submit" class="btn btn-primary w-100">
                            Activate My Account
                        </button>

                    </form>

                </div>
            </div>

            <p class="text-center text-muted mt-3 small">
                If you need assistance, please contact Jazzland Music School.
            </p>

        </div>
    </div>
</div>

@endsection
