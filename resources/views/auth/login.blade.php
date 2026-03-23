@extends('layouts.app')
@section('title', 'Login – Candlekeep Bookstore')

@push('styles')
<style>
/* ── Login page glass card ──────────────────────────────── */
@keyframes cardFadeIn {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
}
.login-page {
    min-height: calc(100vh - 68px);
    display: flex;
    align-items: center;
    justify-content: center;
    background: linear-gradient(-45deg, var(--cream), var(--parchment), #e8d9c0, #eedabb);
    background-size: 400% 400%;
    animation: gradientBG 15s ease infinite;
    padding: 48px 16px;
}

@keyframes gradientBG {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}
.login-card {
    background: var(--cream);
    border: 1.5px solid var(--parchment);
    border-radius: 16px;
    padding: 48px 44px;
    box-shadow: 0 12px 40px rgba(109,35,35,0.14), 0 2px 8px rgba(0,0,0,0.05);
    width: 100%;
    max-width: 440px;
    animation: cardFadeIn 0.6s ease both;
}
.login-card .logo-icon {
    font-size: 2.6rem;
    margin-bottom: 8px;
    display: block;
    text-align: center;
}
.login-card h2 {
    color: var(--burgundy);
    font-family: 'Playfair Display', serif;
    font-size: 1.7rem;
    text-align: center;
    margin-bottom: 28px;
}
.login-card .form-label {
    color: var(--burgundy);
    font-weight: 600;
    font-size: 0.88rem;
    letter-spacing: 0.03em;
}
.login-card .form-control {
    background: var(--cream);
    border: 1.5px solid var(--parchment);
    border-radius: 8px;
    padding: 11px 14px;
    font-size: 0.95rem;
    transition: border-color 0.25s ease, box-shadow 0.25s ease;
}
.login-card .form-control:focus {
    border-color: var(--crimson);
    box-shadow: 0 0 0 0.18rem rgba(163,29,29,0.2);
    background: #fff;
}
.login-card .form-control.is-invalid {
    border-color: var(--crimson);
}
.login-card .invalid-feedback { color: var(--crimson); }
.login-card .btn-login {
    background: var(--crimson);
    color: var(--cream);
    border: none;
    border-radius: 10px;
    font-weight: 700;
    font-size: 1rem;
    padding: 12px;
    width: 100%;
    transition: all 0.2s ease;
    letter-spacing: 0.03em;
}
.login-card .btn-login:hover {
    background: var(--burgundy);
    transform: translateY(-2px);
    box-shadow: 0 8px 20px rgba(109,35,35,0.22);
}
.login-card .register-link {
    color: var(--crimson);
    font-weight: 600;
    text-decoration: none;
    transition: color 0.2s;
}
.login-card .register-link:hover {
    color: var(--burgundy);
    text-decoration: underline;
}
.login-card .divider-line {
    border-bottom: 1px solid var(--parchment);
    margin: 24px 0;
}
</style>
@endpush

@section('content')
<div class="login-page">
    <div class="login-card">

        <span class="logo-icon" style="color:var(--burgundy);">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M4 19.5v-15A2.5 2.5 0 0 1 6.5 2H20v20H6.5a2.5 2.5 0 0 1 0-5H20"/>
            </svg>
        </span>
        <h2>Welcome Back</h2>

        @if ($errors->any())
            <div class="alert py-2 mb-4 rounded-3"
                 style="background:rgba(163,29,29,0.08);border:1.5px solid var(--crimson);color:var(--crimson);">
                @foreach ($errors->all() as $error)
                    <div class="small">{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email Address</label>
                <input type="email" name="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus>
                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" required>
                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="mb-4 d-flex align-items-center gap-2">
                <input type="checkbox" name="remember" class="form-check-input m-0" id="remember"
                       style="accent-color:var(--crimson);">
                <label class="form-check-label small" for="remember"
                       style="color:var(--text-muted);">Remember me</label>
            </div>
            <button type="submit" class="btn-login">Login</button>
        </form>

        <div class="divider-line"></div>
        <p class="text-center mb-0 small" style="color:var(--text-muted);">
            Don't have an account?
            <a href="{{ route('register') }}" class="register-link">Register here</a>
        </p>
    </div>
</div>
@endsection
