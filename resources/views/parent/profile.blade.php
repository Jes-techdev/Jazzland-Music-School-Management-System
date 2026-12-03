
@extends('layouts.public')

@section('title', 'My Profile')

@section('content')

<div class="container py-4">

    <div class="row justify-content-center">
        <div class="col-lg-9">

            {{-- Page Heading --}}
            <div class="mb-4">
                <h3 class="fw-bold mb-1">
                    <i class="bi bi-person-circle me-2 text-primary"></i>
                    My Parent Profile
                </h3>

                <p class="text-muted mb-0">
                    Manage your personal information and contact details.
                </p>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    {{ session('success') }}

                    <button type="button"
                            class="btn-close"
                            data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <strong>Please correct the following errors:</strong>

                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                  action="{{ route('parent.profile.update') }}">

                @csrf
                @method('PUT')

                {{-- Personal Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-person me-2 text-primary"></i>
                            Personal Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="row g-3">

                            <div class="col-md-6">
                                <label class="form-label">
                                    First Name
                                </label>

                                <input type="text"
                                       name="first_name"
                                       class="form-control"
                                       value="{{ old('first_name', $guardian->first_name) }}"
                                       maxlength="100"
                                       required>
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">
                                    Last Name
                                </label>

                                <input type="text"
                                       name="last_name"
                                       class="form-control"
                                       value="{{ old('last_name', $guardian->last_name) }}"
                                       maxlength="100"
                                       required>
                            </div>

                        </div>

                    </div>
                </div>

                {{-- Contact Information --}}
                <div class="card border-0 shadow-sm mb-4">

                    <div class="card-header bg-white py-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-telephone me-2 text-primary"></i>
                            Contact Information
                        </h5>
                    </div>

                    <div class="card-body p-4">

                        <div class="mb-3">
                            <label class="form-label">
                                Email Address
                            </label>

                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ old('email', $guardian->email) }}"
                                   maxlength="255"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">
                                Phone Number
                            </label>

                            <input type="tel"
                                   name="phone"
                                   class="form-control"
                                   value="{{ old('phone', $guardian->phone) }}"
                                   maxlength="30"
                                   required>
                        </div>

                        <div class="mb-0">
                            <label class="form-label">
                                Residential Address
                            </label>

                            <textarea name="address"
                                      class="form-control"
                                      rows="3"
                                      maxlength="500">{{ old('address', $guardian->address) }}</textarea>
                        </div>

                    </div>
                </div>

                {{-- Form Actions --}}
                <div class="d-flex justify-content-between">

                    <a href="{{ route('parent.dashboard') }}"
                       class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-1"></i>
                        Back to Dashboard
                    </a>

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-check-circle me-1"></i>
                        Save Changes
                    </button>

                </div>

            </form>

            <hr class="my-4">

            <div class="mt-4">
                <h4>Change Password</h4>
                <p class="text-muted">
                    Update your account password regularly to keep your account secure.
                </p>

                @if(session('password_success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {{ session('password_success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <form method="POST" action="{{ route('parent.profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label">Current Password</label>
                        <input type="password"
                            name="current_password"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">New Password</label>
                        <input type="password"
                            name="password"
                            class="form-control"
                            required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Confirm New Password</label>
                        <input type="password"
                            name="password_confirmation"
                            class="form-control"
                            required>
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Change Password
                    </button>
                </form>
            </div>                      

        </div>
    </div>

</div>

@endsection
