@extends('layouts.app')
@section('title', 'Create Account – Candlekeep Bookstore')

@push('styles')
<style>
@keyframes cardFadeIn {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}
.register-page {
    min-height: calc(100vh - 68px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(160deg, var(--cream) 0%, var(--parchment) 100%);
    padding: 48px 16px;
}
.register-card {
    background: var(--cream);
    border: 1.5px solid var(--parchment);
    border-radius: 16px;
    padding: 44px 44px;
    box-shadow: 0 12px 40px rgba(109,35,35,0.14), 0 2px 8px rgba(0,0,0,0.05);
    width: 100%;
    max-width: 500px;
    animation: cardFadeIn 0.6s ease both;
}
.register-card .logo-icon { font-size: 2.4rem; display: block; text-align: center; margin-bottom: 6px; }
.register-card h2 {
    color: var(--burgundy);
    font-family: 'Playfair Display', serif;
    font-size: 1.6rem;
    text-align: center;
    margin-bottom: 24px;
}
.register-card .form-label {
    color: var(--burgundy);
    font-weight: 600;
    font-size: 0.87rem;
    letter-spacing: 0.03em;
}
.register-card .form-control {
    background: var(--cream);
    border: 1.5px solid var(--parchment);
    border-radius: 8px;
    padding: 10px 14px;
    font-size: 0.93rem;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}
.register-card .form-control:focus {
    border-color: var(--crimson);
    box-shadow: 0 0 0 0.15rem rgba(163,29,29,0.2);
    background: #fff;
}
.register-card .form-control.is-invalid { border-color: var(--crimson); }
.register-card .invalid-feedback { color: var(--crimson); font-size: 0.82rem; }
.register-card .form-text { color: var(--text-muted); font-size: 0.8rem; }
.register-card .btn-register {
    background: var(--crimson);
    color: var(--cream);
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1rem;
    padding: 12px;
    width: 100%;
    transition: all 0.2s ease;
}
.register-card .btn-register:hover {
    background: var(--burgundy);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(109,35,35,0.22);
}
.register-card .login-link { color: var(--crimson); font-weight: 600; text-decoration: none; }
.register-card .login-link:hover { color: var(--burgundy); text-decoration: underline; }
.register-card .req-star { color: var(--crimson); }
</style>
@endpush

@section('content')
<div class="register-page">
    <div class="register-card">
        <span class="logo-icon" style="color:var(--burgundy);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h2>Create Account</h2>

        @if ($errors->any())
            <div class="alert py-2 mb-4 rounded-3"
                 style="background:rgba(163,29,29,0.08);border:1.5px solid var(--crimson);color:var(--crimson);">
                <ul class="mb-0 ps-3 small">
                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Full Name <span class="req-star">*</span></label>
                <input type="text" name="name"
                       class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name') }}" required maxlength="255">
                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Email Address <span class="req-star">*</span></label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password <span class="req-star">*</span></label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                <div class="form-text">Minimum 8 characters.</div>
            </div>
            <div class="mb-3">
                <label class="form-label">Confirm Password <span class="req-star">*</span></label>
                <input type="password" name="password_confirmation" class="form-control" required>
            </div>
            <div class="mb-4">
                <label class="form-label">Profile Photo <span style="color:var(--text-muted);font-weight:400;">(optional)</span></label>
                <input type="file" name="photo"
                       class="form-control @error('photo') is-invalid @enderror" accept="image/*">
                @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <button type="submit" class="btn-register">Create My Account</button>
        </form>

        <p class="text-center mt-4 mb-0 small" style="color:var(--text-muted);">
            Already have an account?
            <a href="{{ route('login') }}" class="login-link">Login here</a>
        </p>
    </div>
</div>
@endsection
