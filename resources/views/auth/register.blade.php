@extends('layouts.app')

@section('title', __('messages.register'))

@section('content')
<div class="auth-split">
    <div class="row g-0">
        {{-- Left Brand Panel --}}
        <div class="col-md-5 auth-brand-panel d-none d-md-flex">
            <div>
                <div class="d-inline-flex align-items-center gap-2 mb-4">
                    <span class="d-inline-flex align-items-center justify-content-center rounded bg-white text-success" style="width: 28px; height: 28px; font-size: 0.85rem;">
                        <i class="bi bi-bag-heart-fill"></i>
                    </span>
                    <strong style="font-family: var(--font-display); font-size: 1.15rem;">Thriftly</strong>
                </div>
                <h2 class="mb-2">{{ __('messages.auth_panel_title') }}</h2>
                <p class="small mb-4">{{ __('messages.auth_panel_sub') }}</p>

                <ul class="list-unstyled small mb-0 d-grid gap-2" style="color: rgba(255,253,248,0.88);">
                    <li><i class="bi bi-patch-check me-2"></i>{{ __('messages.auth_bullet_1') }}</li>
                    <li><i class="bi bi-chat-dots me-2"></i>{{ __('messages.auth_bullet_2') }}</li>
                    <li><i class="bi bi-shield-check me-2"></i>{{ __('messages.auth_bullet_3') }}</li>
                </ul>
            </div>
            <div class="small" style="color: rgba(255,253,248,0.6);">
                &copy; {{ date('Y') }} Thriftly
            </div>
        </div>

        {{-- Right Register Form --}}
        <div class="col-md-7 p-4 p-lg-5">
            <div class="mb-3">
                <h3 class="fw-bold mb-1">{{ __('messages.register') }}</h3>
                <p class="text-muted small mb-0">{{ __('messages.register_dual_note') }}</p>
            </div>

            <form action="{{ route('register.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold">{{ __('messages.full_name') }}</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light">@</span>
                        <input type="text" name="name" id="name" value="{{ old('name') }}"
                               placeholder="syakira_thrift"
                               class="form-control @error('name') is-invalid @enderror" required autofocus>
                    </div>
                    <div class="form-text">{{ __('messages.username_hint') }}</div>
                    @error('name')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label for="email" class="form-label fw-semibold">{{ __('messages.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="form-control @error('email') is-invalid @enderror" required>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="phone" class="form-label fw-semibold">{{ __('messages.phone') }}</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone') }}"
                               class="form-control @error('phone') is-invalid @enderror" placeholder="0812xxxxxxxx" required>
                        @error('phone')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-6">
                        <label for="password" class="form-label fw-semibold">{{ __('messages.password') }}</label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="password_confirmation" class="form-label fw-semibold">{{ __('messages.password_confirm') }}</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="form-control" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                    {{ __('messages.register') }}
                </button>
            </form>

            <p class="text-center mt-3 mb-0 small text-muted">
                {{ __('messages.have_account') }}
                <a href="{{ route('login') }}" class="text-success fw-semibold text-decoration-none">{{ __('messages.login') }}</a>
            </p>
        </div>
    </div>
</div>
@endsection
