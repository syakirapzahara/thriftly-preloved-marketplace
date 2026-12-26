@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-5 col-lg-4">
        <div class="card">
            <div class="card-body p-4">
                <div class="mb-4">
                    <h4 class="fw-bold mb-1">{{ __('messages.login') }}</h4>
                    <p class="text-muted small mb-0">{{ __('messages.app_tagline') }}</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-semibold">{{ __('messages.email') }}</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}"
                               placeholder="nama@email.com"
                               class="form-control @error('email') is-invalid @enderror" required autofocus>
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label small fw-semibold">{{ __('messages.password') }}</label>
                        <input type="password" name="password" id="password"
                               class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label small text-secondary">{{ __('messages.remember_me') }}</label>
                    </div>

                    <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                        {{ __('messages.login') }}
                    </button>
                </form>

                <hr class="my-4">
                <p class="text-center mb-3 small text-muted">
                    {{ __('messages.no_account') }}
                    <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">{{ __('messages.register') }}</a>
                </p>

                <div class="p-3 rounded border" style="background-color: var(--thriftly-surface-subtle);">
                    <div class="spec-label mb-2">Demo Accounts (password: <code>password</code>)</div>
                    <div class="d-grid gap-2">
                        <button type="button" class="demo-account-btn" onclick="fillDemo('nadia@thriftly.test')">
                            <span class="fw-semibold">@nadia_thrift</span>
                            <span class="badge badge-soft-success">{{ __('messages.role_member') }}</span>
                        </button>
                        <button type="button" class="demo-account-btn" onclick="fillDemo('budi@thriftly.test')">
                            <span class="fw-semibold">@budi_s</span>
                            <span class="badge badge-soft-success">{{ __('messages.role_member') }}</span>
                        </button>
                        <button type="button" class="demo-account-btn" onclick="fillDemo('admin@thriftly.test')">
                            <span class="fw-semibold">@admin_thriftly</span>
                            <span class="badge badge-soft-neutral">Admin</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
function fillDemo(email) {
    document.getElementById('email').value = email;
    document.getElementById('password').value = 'password';
}
</script>
@endpush
