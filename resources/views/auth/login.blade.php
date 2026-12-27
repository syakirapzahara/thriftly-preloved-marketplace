@extends('layouts.app')

@section('title', __('messages.login'))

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

        {{-- Right Login Form --}}
        <div class="col-md-7 p-4 p-lg-5">
            <div class="mb-3">
                <h3 class="fw-bold mb-1">{{ __('messages.login') }}</h3>
                <p class="text-muted small mb-0">{{ __('messages.app_tagline') }}</p>
            </div>

            <form action="{{ route('login.post') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold">{{ __('messages.email') }}</label>
                    <input type="email" name="email" id="email" value="{{ old('email') }}"
                           placeholder="nama@email.com"
                           class="form-control @error('email') is-invalid @enderror" required autofocus>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold">{{ __('messages.password') }}</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password"
                               class="form-control border-end-0 @error('password') is-invalid @enderror" required>
                        <button type="button" class="btn btn-outline-secondary border-start-0" id="togglePassBtn" aria-label="Toggle password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror
                </div>

                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="form-check mb-0">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label small text-secondary">{{ __('messages.remember_me') }}</label>
                    </div>
                </div>

                <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                    {{ __('messages.login') }}
                </button>
            </form>

            <p class="text-center my-3 small text-muted">
                {{ __('messages.no_account') }}
                <a href="{{ route('register') }}" class="text-success fw-semibold text-decoration-none">{{ __('messages.register') }}</a>
            </p>

            {{-- Compact Demo Accounts Strip (Fits Above the Fold) --}}
            <div class="p-3 rounded border" style="background-color: var(--thriftly-surface-subtle);">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="spec-label mb-0">Demo Accounts</span>
                    <span class="small text-muted">password: <code>password</code></span>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary bg-white flex-grow-1" onclick="fillDemo('nadia@thriftly.test')">
                        <strong>@nadia_thrift</strong> <span class="text-muted">(Member)</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary bg-white flex-grow-1" onclick="fillDemo('budi@thriftly.test')">
                        <strong>@budi_s</strong> <span class="text-muted">(Member)</span>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary bg-white flex-grow-1" onclick="fillDemo('admin@thriftly.test')">
                        <strong>@admin_thriftly</strong> <span class="text-muted">(Admin)</span>
                    </button>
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
const toggleBtn = document.getElementById('togglePassBtn');
const passInput = document.getElementById('password');
if (toggleBtn && passInput) {
    toggleBtn.addEventListener('click', () => {
        const isPwd = passInput.type === 'password';
        passInput.type = isPwd ? 'text' : 'password';
        toggleBtn.innerHTML = isPwd ? '<i class="bi bi-eye-slash"></i>' : '<i class="bi bi-eye"></i>';
    });
}
</script>
@endpush
