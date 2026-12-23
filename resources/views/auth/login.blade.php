@extends('layouts.auth')

@section('content')
<div class="auth-page">
    <div class="auth-card">

        <div class="auth-brand">
            <img src="{{ asset('images/stenoveer-logo.png') }}"
                 alt="Stenoveer"
                 class="auth-logo">

            <span>STUDENT PORTAL</span>
        </div>

        <div class="auth-heading">
            <h2>Welcome Back!</h2>
            <p>Sign in to continue your preparation journey.</p>
        </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info">
                {{ session('info') }}
            </div>
        @endif

        @if($errors->any())
            <div class="alert alert-danger">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">
                    Email Address
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-control"
                    value="{{ old('email') }}"
                    placeholder="Enter your email address"
                    autocomplete="email"
                    required
                    autofocus
                >
            </div>

            <div class="mb-2">
                <label for="password" class="form-label">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control"
                    placeholder="Enter your password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <div class="login-options">
                <label class="remember-option">
                    <input
                        type="checkbox"
                        name="remember"
                        value="1"
                    >
                    <span>Remember me</span>
                </label>

                <a href="#" class="forgot-link">
                    Forgot Password?
                </a>
            </div>

            <button type="submit" class="btn login-btn w-100">
                Sign In
            </button>
        </form>

        <div class="auth-divider">
            <span>New to Stenoveer?</span>
        </div>

        <a href="{{ route('register') }}" class="register-link">
            Create Your Student Account
        </a>

        <p class="auth-footer">
            © {{ date('Y') }} Stenoveer. All rights reserved.
        </p>

    </div>
</div>

<style>
.auth-page {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 35px 15px;
    background: #f4f7fc;
    font-family: 'Inter', sans-serif;
}

.auth-card {
    width: 100%;
    max-width: 460px;
    padding: 38px;
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 16px;
    box-shadow: 0 15px 45px rgba(23, 37, 84, .07);
}

.auth-brand {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 35px;
}

.auth-logo {
    max-width: 155px;
    max-height: 55px;
    object-fit: contain;
}

.auth-brand span {
    font-size: 10px;
    font-weight: 800;
    letter-spacing: 1px;
    color: #2563eb;
}

.auth-heading {
    margin-bottom: 25px;
}

.auth-heading h2 {
    color: #172554;
    font-size: 27px;
    font-weight: 800;
    margin-bottom: 8px;
}

.auth-heading p {
    color: #64748b;
    font-size: 13px;
    margin: 0;
}

.auth-card .form-label {
    color: #334155;
    font-size: 12px;
    font-weight: 700;
    margin-bottom: 8px;
}

.auth-card .form-control {
    height: 48px;
    border: 1px solid #dce3ed;
    border-radius: 8px;
    font-size: 13px;
    padding: 0 14px;
}

.auth-card .form-control:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, .1);
}

.login-options {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin: 16px 0 23px;
}

.remember-option {
    display: flex;
    align-items: center;
    gap: 7px;
    font-size: 11px;
    color: #475569;
}

.remember-option input {
    accent-color: #2563eb;
}

.forgot-link {
    font-size: 11px;
    color: #2563eb;
    text-decoration: none;
    font-weight: 700;
}

.login-btn {
    height: 48px;
    border: none;
    border-radius: 8px;
    background: #2563eb;
    color: #fff;
    font-size: 13px;
    font-weight: 700;
}

.login-btn:hover {
    background: #1d4ed8;
    color: #fff;
}

.auth-divider {
    display: flex;
    align-items: center;
    gap: 12px;
    margin: 25px 0 18px;
    color: #94a3b8;
    font-size: 11px;
}

.auth-divider::before,
.auth-divider::after {
    content: "";
    flex: 1;
    height: 1px;
    background: #e2e8f0;
}

.register-link {
    display: block;
    text-align: center;
    padding: 13px;
    border: 1px solid #2563eb;
    border-radius: 8px;
    color: #2563eb;
    font-size: 12px;
    font-weight: 700;
    text-decoration: none;
}

.register-link:hover {
    background: #eff6ff;
}

.auth-footer {
    text-align: center;
    color: #94a3b8;
    font-size: 10px;
    margin: 25px 0 0;
}

@media (max-width: 480px) {
    .auth-card {
        padding: 26px 20px;
    }

    .auth-brand {
        margin-bottom: 27px;
    }
}
</style>
@endsection
