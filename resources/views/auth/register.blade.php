@extends('layouts.app')

@section('title', __('messages.register'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h4 class="card-title mb-1 text-center">{{ __('messages.register') }}</h4>
                <p class="text-muted text-center small mb-3">{{ __('messages.register_dual_note') }}</p>

                <form action="{{ route('register.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label fw-semibold">{{ __('messages.full_name') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light">@</span>
                            <input type="text" name="name" id="name" value="{{ old('name') }}"
                                   placeholder="syakira_thrift"
                                   class="form-control @error('name') is-invalid @enderror" required>
                        </div>
                        <div class="form-text">{{ __('messages.username_hint') }}</div>
                        @error('name')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label">{{ __('messages.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">{{ __('messages.phone') }}</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="password" class="form-label">{{ __('messages.password') }}</label>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="password_confirmation" class="form-label">{{ __('messages.password_confirm') }}</label>
                            <input type="password" name="password_confirmation" id="password_confirmation"
                                   class="form-control" required>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success w-100">{{ __('messages.register') }}</button>
                </form>

                <hr>
                <p class="text-center mb-0 small">
                    {{ __('messages.have_account') }}
                    <a href="{{ route('login') }}" class="text-success fw-semibold">{{ __('messages.login') }}</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
