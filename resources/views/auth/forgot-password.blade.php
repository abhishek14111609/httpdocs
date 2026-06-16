@extends('layouts.app')
@section('title', 'Forgot Password - Lily\'s Nook')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center py-5">
            <div class="col-lg-5 col-md-8">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Forgot Password?</h1>
                        <p class="text-muted small">Enter your email and we'll send you a reset link.</p>
                    </div>

                    @if (session('status'))
                        <div class="alert alert-success border-0 rounded-3 mb-4 small">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-4 small">
                            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="name@example.com"
                                value="{{ old('email') }}" required autofocus>
                        </div>
                        <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm mb-4">
                            Send Reset Link
                        </button>
                        <div class="text-center">
                            <a href="{{ route('login') }}" class="text-primary fw-bold text-decoration-none small">Back to Login</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
