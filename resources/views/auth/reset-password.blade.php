@extends('layouts.app')
@section('title', 'Reset Password - Lily\'s Nook')

@section('content')
    <div class="container py-5">
        <div class="row justify-content-center py-5">
            <div class="col-lg-5 col-md-8">
                <div class="card border-0 shadow-lg rounded-4 p-4 p-md-5">
                    <div class="text-center mb-4">
                        <h1 class="h3 fw-bold mb-2">Reset Password</h1>
                        <p class="text-muted small">Enter your new password below.</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger border-0 rounded-3 mb-4 small">
                            <ul class="mb-0">@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.update') }}">
                        @csrf
                        <input type="hidden" name="token" value="{{ $token }}">

                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase">Email Address</label>
                            <input type="email" name="email" class="form-control"
                                value="{{ old('email', request('email')) }}" required autofocus>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-bold text-uppercase">New Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Min 8 characters" required>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-bold text-uppercase">Confirm New Password</label>
                            <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required>
                        </div>
                        <button type="submit" class="btn btn-dark btn-lg w-100 rounded-pill py-3 fw-bold shadow-sm">
                            Reset Password
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
