@extends('layouts.student')

@section('title', 'My Profile')
@section('page-heading', 'My Profile')

@section('content')

<div class="student-profile-page">

    {{-- Profile Heading --}}
    <div class="profile-page-heading">
        <div>
            <h2>My Profile</h2>
            <p>Manage your personal information and account details.</p>
        </div>

        <span class="account-status">
            <span></span> Active Account
        </span>
    </div>

    {{-- Alerts --}}
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Please correct the following:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-4">

        {{-- Profile Overview --}}
        <div class="col-lg-4">

            <div class="profile-overview-card">

                <div class="profile-cover"></div>

                <div class="profile-overview-content">

                    <div class="profile-large-avatar">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>

                    <h3>{{ $user->name }}</h3>

                    <p>{{ $user->email }}</p>

                    <span class="student-role-badge">
                        Student Account
                    </span>

                    <div class="profile-overview-divider"></div>

                    <div class="overview-detail">
                        <span>Mobile Number</span>
                        <strong>{{ $user->mobile ?: 'Not provided' }}</strong>
                    </div>

                    <div class="overview-detail">
                        <span>Target Examination</span>
                        <strong>{{ $user->target_exam ?: 'Not selected' }}</strong>
                    </div>

                    <div class="overview-detail">
                        <span>Member Since</span>
                        <strong>{{ $user->created_at?->format('d M Y') ?? 'N/A' }}</strong>
                    </div>

                </div>

            </div>

            <div class="profile-security-note">
                <div class="security-icon">🔒</div>
                <div>
                    <strong>Your account is secure</strong>
                    <p>Keep your account information accurate and up to date.</p>
                </div>
            </div>

        </div>

        {{-- Edit Profile --}}
        <div class="col-lg-8">

            <div class="profile-form-card">

                <div class="profile-form-heading">
                    <div>
                        <h3>Personal Information</h3>
                        <p>Update your details below.</p>
                    </div>

                    <span class="edit-icon">✎</span>
                </div>

                <form method="POST" action="{{ route('student.profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">

                        {{-- Full Name --}}
                        <div class="col-md-6">
                            <label for="name" class="form-label">
                                Full Name <span>*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                id="name"
                                class="form-control"
                                value="{{ old('name', $user->name) }}"
                                placeholder="Enter your full name"
                                maxlength="255"
                                required
                            >
                        </div>

                        {{-- Email --}}
                        <div class="col-md-6">
                            <label for="email" class="form-label">
                                Email Address <span>*</span>
                            </label>

                            <input
                                type="email"
                                name="email"
                                id="email"
                                class="form-control"
                                value="{{ old('email', $user->email) }}"
                                placeholder="Enter your email"
                                maxlength="255"
                                required
                            >
                        </div>

                        {{-- Mobile --}}
                        <div class="col-md-6">
                            <label for="mobile" class="form-label">
                                Mobile Number <span>*</span>
                            </label>

                            <input
                                type="tel"
                                name="mobile"
                                id="mobile"
                                class="form-control"
                                value="{{ old('mobile', $user->mobile) }}"
                                placeholder="10-digit mobile number"
                                inputmode="numeric"
                                pattern="[0-9]{10}"
                                maxlength="10"
                                required
                            >
                        </div>

                        {{-- Target Exam --}}
                        <div class="col-md-6">
                            <label for="target_exam" class="form-label">
                                Target Examination <span>*</span>
                            </label>

                            <select
                                name="target_exam"
                                id="target_exam"
                                class="form-select"
                                required
                            >
                                <option value="">Select your examination</option>

                                @php
                                    $exams = [
                                        'SSC CGL',
                                        'SSC CHSL',
                                        'SSC MTS',
                                        'SSC CPO',
                                        'SSC GD',
                                        'SSC Stenographer',
                                        'SSC Selection Post',
                                        'UPPSC',
                                        'UPPSC RO/ARO',
                                        'BPSC',
                                        'MPPSC',
                                        'RRB NTPC',
                                        'RRB Group D',
                                        'RRB ALP',
                                        'Other',
                                    ];
                                @endphp

                                @foreach($exams as $exam)
                                    <option
                                        value="{{ $exam }}"
                                        {{ old('target_exam', $user->target_exam) === $exam ? 'selected' : '' }}
                                    >
                                        {{ $exam }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="profile-form-divider"></div>

                    <div class="form-actions">
                        <a href="{{ route('student.dashboard') }}" class="cancel-btn">
                            Cancel
                        </a>

                        <button type="submit" class="save-profile-btn">
                            Save Changes →
                        </button>
                    </div>

                </form>

            </div>

            {{-- Account Information --}}
            <div class="account-info-card">

                <h3>Account Information</h3>

                <div class="account-info-row">
                    <span>Account ID</span>
                    <strong>#{{ $user->id }}</strong>
                </div>

                <div class="account-info-row">
                    <span>Account Type</span>
                    <strong>Student</strong>
                </div>

                <div class="account-info-row">
                    <span>Last Updated</span>
                    <strong>{{ $user->updated_at?->format('d M Y, h:i A') ?? 'N/A' }}</strong>
                </div>

            </div>

        </div>

    </div>

</div>

<style>
.student-profile-page {
    width: 100%;
    color: #172554;
}

/* Heading */

.profile-page-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 15px;
    margin-bottom: 24px;
}

.profile-page-heading h2 {
    font-size: 22px;
    font-weight: 800;
    margin: 0 0 6px;
}

.profile-page-heading p {
    color: #64748b;
    font-size: 12px;
    margin: 0;
}

.account-status {
    display: inline-flex;
    align-items: center;
    gap: 7px;
    background: #dcfce7;
    color: #15803d;
    padding: 8px 12px;
    border-radius: 30px;
    font-size: 11px;
    font-weight: 700;
    white-space: nowrap;
}

.account-status span {
    width: 7px;
    height: 7px;
    background: #22c55e;
    border-radius: 50%;
}

/* Overview */

.profile-overview-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 13px;
    overflow: hidden;
}

.profile-cover {
    height: 105px;
    background: linear-gradient(120deg, #172554, #2563eb);
}

.profile-overview-content {
    padding: 0 22px 24px;
    text-align: center;
}

.profile-large-avatar {
    width: 86px;
    height: 86px;
    display: grid;
    place-items: center;
    margin: -43px auto 15px;
    position: relative;
    background: #dbeafe;
    border: 5px solid #fff;
    border-radius: 50%;
    color: #1d4ed8;
    font-size: 32px;
    font-weight: 800;
}

.profile-overview-content h3 {
    font-size: 18px;
    font-weight: 800;
    margin: 0 0 6px;
    overflow-wrap: anywhere;
}

.profile-overview-content > p {
    color: #64748b;
    font-size: 12px;
    overflow-wrap: anywhere;
}

.student-role-badge {
    display: inline-block;
    background: #eff6ff;
    color: #2563eb;
    border-radius: 20px;
    padding: 7px 13px;
    font-size: 10px;
    font-weight: 700;
}

.profile-overview-divider,
.profile-form-divider {
    height: 1px;
    background: #edf0f5;
    margin: 22px 0;
}

.overview-detail {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    text-align: left;
    margin-bottom: 16px;
}

.overview-detail:last-child {
    margin-bottom: 0;
}

.overview-detail span {
    color: #64748b;
    font-size: 11px;
}

.overview-detail strong {
    color: #172554;
    font-size: 11px;
    text-align: right;
    overflow-wrap: anywhere;
}

/* Security */

.profile-security-note {
    display: flex;
    align-items: flex-start;
    gap: 12px;
    background: #eff6ff;
    border: 1px solid #dbeafe;
    border-radius: 11px;
    padding: 17px;
    margin-top: 18px;
}

.security-icon {
    font-size: 20px;
}

.profile-security-note strong {
    font-size: 12px;
}

.profile-security-note p {
    font-size: 11px;
    color: #64748b;
    margin: 5px 0 0;
}

/* Profile Form */

.profile-form-card,
.account-info-card {
    background: #fff;
    border: 1px solid #e8edf5;
    border-radius: 13px;
    padding: 25px;
}

.profile-form-heading {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 25px;
}

.profile-form-heading h3,
.account-info-card h3 {
    font-size: 16px;
    font-weight: 800;
    margin: 0 0 6px;
}

.profile-form-heading p {
    color: #64748b;
    font-size: 11px;
    margin: 0;
}

.edit-icon {
    width: 37px;
    height: 37px;
    display: grid;
    place-items: center;
    border-radius: 9px;
    background: #eff6ff;
    color: #2563eb;
    font-size: 18px;
}

.profile-form-card .form-label {
    font-size: 11px;
    font-weight: 700;
    color: #334155;
    margin-bottom: 8px;
}

.profile-form-card .form-label span {
    color: #dc2626;
}

.profile-form-card .form-control,
.profile-form-card .form-select {
    height: 46px;
    border: 1px solid #dce3ed;
    border-radius: 7px;
    font-size: 12px;
    color: #334155;
}

.profile-form-card .form-control:focus,
.profile-form-card .form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}

.form-actions {
    display: flex;
    justify-content: flex-end;
    gap: 12px;
}

.cancel-btn,
.save-profile-btn {
    display: inline-flex;
    justify-content: center;
    align-items: center;
    padding: 11px 18px;
    border-radius: 7px;
    font-size: 11px;
    font-weight: 700;
    text-decoration: none;
}

.cancel-btn {
    border: 1px solid #dce3ed;
    color: #475569;
    background: #fff;
}

.save-profile-btn {
    border: 0;
    color: #fff;
    background: #2563eb;
    cursor: pointer;
}

.save-profile-btn:hover {
    background: #1d4ed8;
}

/* Account Information */

.account-info-card {
    margin-top: 20px;
}

.account-info-card h3 {
    margin-bottom: 20px;
}

.account-info-row {
    display: flex;
    justify-content: space-between;
    gap: 15px;
    padding: 13px 0;
    border-bottom: 1px solid #edf0f5;
}

.account-info-row:last-child {
    border-bottom: 0;
    padding-bottom: 0;
}

.account-info-row span {
    color: #64748b;
    font-size: 11px;
}

.account-info-row strong {
    color: #172554;
    font-size: 11px;
    text-align: right;
}

/* Responsive */

@media (max-width: 575px) {
    .profile-page-heading {
        align-items: flex-start;
        flex-direction: column;
    }

    .profile-form-card,
    .account-info-card {
        padding: 18px;
    }

    .form-actions {
        flex-direction: column-reverse;
    }

    .form-actions a,
    .form-actions button {
        width: 100%;
    }
}
</style>

@endsection
