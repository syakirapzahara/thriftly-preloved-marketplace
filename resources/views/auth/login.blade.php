@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title mb-3 text-center">{{ __('messages.login') }}</h4>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('messages.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label">{{ __('messages.password') }}</label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label">{{ __('messages.remember_me') }}</label>
                    </div>

                    <button type="submit" class="btn btn-success w-100">{{ __('messages.login') }}</button>
                </form>

                <hr>
                <p class="text-center mb-2 small">
                    {{ __('messages.no_account') }}
                    <a href="{{ route('register') }}" class="text-success fw-semibold">{{ __('messages.register') }}</a>
                </p>

                <div class="bg-light rounded p-2 small text-muted mt-3">
                    <strong>Demo Accounts (password: <code>password</code>):</strong><br>
                    Admin: <code>admin@thriftly.test</code><br>
                    Member 1 (Buy &amp; Sell): <code>nadia@thriftly.test</code><br>
                    Member 2 (Buy &amp; Sell): <code>budi@thriftly.test</code>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
