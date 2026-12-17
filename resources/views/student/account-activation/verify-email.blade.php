@extends('layouts.public')

@section('title', 'Verify Student Account')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-6">

            <div class="card shadow-sm border-0">
                <div class="card-body p-4 p-md-5">

                    <div class="text-center mb-4">
                        <h2 class="fw-bold">Verify Your Email</h2>
                        <p class="text-muted">
                            Welcome to Jazzland Music School,
                            {{ $student->first_name }}.
                        </p>
                    </div>

                    <p>
                        Your student account registration is almost complete.
                        Please confirm that you own the email address below.
                    </p>

                    <div class="alert alert-light border">
                        <strong>Email address:</strong>
                        {{ $student->user->email }}
                    </div>

                    <p class="text-muted small">
                        Once you confirm, your student account will become
                        active. You can then log in using your student username
                        and the password you selected during registration.
                    </p>

                    <form method="POST" action="{{ $activationUrl }}">
                        @csrf

                        <button type="submit" class="btn btn-primary w-100">
                            Verify Email and Activate Account
                        </button>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
