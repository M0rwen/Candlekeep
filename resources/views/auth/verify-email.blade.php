@extends('layouts.app')

@section('title', 'Verify Your Email - Candlekeep Bookstore')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body p-4 text-center">
                    <h2 class="h4 text-earth mb-3">Verify your email address</h2>
                    <p class="text-muted mb-4">
                        We've sent a verification link to your email address. Please click the link in that email to verify your account. You can then log in and use the site.
                    </p>
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    <form method="POST" action="{{ route('verification.send') }}">
                        @csrf
                        <button type="submit" class="btn btn-earth">Resend verification email</button>
                    </form>
                    <p class="mt-4 mb-0 small text-muted">
                        Didn't receive the email? Check your spam folder or click Resend above.
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
