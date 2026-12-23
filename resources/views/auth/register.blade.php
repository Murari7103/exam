
@extends('layouts.auth')

@section('title', 'Student Registration')

@section('content')

<div class="container">
    <div class="row justify-content-center">
        <div class="col-lg-6 col-md-8">

            <div class="auth-card mx-auto">

                <!-- Heading -->
                <div class="text-center mb-4">

                    <div class="mb-3">
                        <span class="badge rounded-pill px-3 py-2"
                              style="background:#eff6ff;color:#2563eb;">
                            STUDENT REGISTRATION
                        </span>
                    </div>

                    <h2 class="auth-title mb-2">
                        Create Your Account
                    </h2>

                    <p class="auth-subtitle mb-0">
                        Join Stenoveer and start preparing for your dream examination.
                    </p>

                </div>

                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Validation Errors -->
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

                <!-- Registration Form -->
                <form action="{{ route('register') }}" method="POST">

                    @csrf

                    <!-- Full Name -->
                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">
                            Full Name
                        </label>

                        <input
                            type="text"
                            name="name"
                            id="name"
                            class="form-control"
                            placeholder="Enter your full name"
                            value="{{ old('name') }}"
                            required
                            autocomplete="name"
                        >
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">
                            Email Address
                        </label>

                        <input
                            type="email"
                            name="email"
                            id="email"
                            class="form-control"
                            placeholder="Enter your email address"
                            value="{{ old('email') }}"
                            required
                            autocomplete="email"
                        >
                    </div>

                    <!-- Mobile -->
                    <div class="mb-3">
                        <label for="mobile" class="form-label fw-semibold">
                            Mobile Number
                        </label>

                        <input
                            type="tel"
                            name="mobile"
                            id="mobile"
                            class="form-control"
                            placeholder="Enter your mobile number"
                            value="{{ old('mobile') }}"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            required
                            autocomplete="tel"
                        >
                    </div>

                    <!-- Target Exam -->
                    <div class="mb-3">
                        <label for="target_exam" class="form-label fw-semibold">
                            Target Examination
                        </label>

                        <select
                            name="target_exam"
                            id="target_exam"
                            class="form-select form-control"
                            required
                        >
                            <option value="">Select your target examination</option>

                            <option value="SSC CGL" {{ old('target_exam') == 'SSC CGL' ? 'selected' : '' }}>
                                SSC CGL
                            </option>

                            <option value="SSC CHSL" {{ old('target_exam') == 'SSC CHSL' ? 'selected' : '' }}>
                                SSC CHSL
                            </option>

                            <option value="SSC MTS" {{ old('target_exam') == 'SSC MTS' ? 'selected' : '' }}>
                                SSC MTS
                            </option>

                            <option value="SSC CPO" {{ old('target_exam') == 'SSC CPO' ? 'selected' : '' }}>
                                SSC CPO
                            </option>

                            <option value="Railway" {{ old('target_exam') == 'Railway' ? 'selected' : '' }}>
                                Railway
                            </option>

                            <option value="BPSC" {{ old('target_exam') == 'BPSC' ? 'selected' : '' }}>
                                BPSC
                            </option>

                            <option value="UPPSC" {{ old('target_exam') == 'UPPSC' ? 'selected' : '' }}>
                                UPPSC
                            </option>

                            <option value="Other" {{ old('target_exam') == 'Other' ? 'selected' : '' }}>
                                Other
                            </option>
                        </select>
                    </div>

                    <!-- Password -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">
                            Password
                        </label>

                        <input
                            type="password"
                            name="password"
                            id="password"
                            class="form-control"
                            placeholder="Create a password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <!-- Confirm Password -->
                    <div class="mb-4">
                        <label for="password_confirmation" class="form-label fw-semibold">
                            Confirm Password
                        </label>

                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            class="form-control"
                            placeholder="Confirm your password"
                            required
                            minlength="8"
                            autocomplete="new-password"
                        >
                    </div>

                    <!-- Terms -->
                    <div class="form-check mb-4">
                        <input
                            class="form-check-input"
                            type="checkbox"
                            id="terms"
                            required
                        >

                        <label class="form-check-label small" for="terms">
                            I agree to the
                            <a href="#" class="auth-link">Terms & Conditions</a>
                            and
                            <a href="#" class="auth-link">Privacy Policy</a>.
                        </label>
                    </div>

                    <!-- Submit -->
                    <button type="submit"
                            class="btn btn-stenoveer w-100">
                        Create Account
                    </button>

                </form>

                <!-- Login Link -->
                <div class="text-center mt-4">
                    <p class="mb-0 small text-secondary">
                        Already have an account?
                        <a href="{{ route('login') }}" class="auth-link">
                            Login here
                        </a>
                    </p>
                </div>

            </div>

        </div>
    </div>
</div>

@endsection
