@extends('layouts.app')

@section('title', __('messages.login'))

@section('content')
<div class="row justify-content-center py-3">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="text-center mb-3">
                    <div class="stat-icon mx-auto mb-2"><i class="bi bi-bag-heart-fill"></i></div>
                    <h4 class="fw-bold mb-1">{{ __('messages.login') }}</h4>
                    <p class="text-muted small mb-0">{{ __('messages.app_tagline') }}</p>
                </div>

                <form action="{{ route('login.post') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">{{ __('messages.email') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-envelope"></i></span>
                            <input type="email" name="email" id="email" value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">{{ __('messages.password') }}</label>
                        <div class="input-group">
                            <span class="input-group-text bg-light"><i class="bi bi-lock"></i></span>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror" required>
                        </div>
                        @error('password')
                            <div class="text-danger small mt-1">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3 form-check">
                        <input type="checkbox" name="remember" id="remember" class="form-check-input">
                        <label for="remember" class="form-check-label small">{{ __('messages.remember_me') }}</label>
                    </div>

                    <button type="submit" class="btn btn-success w-100 rounded-pill fw-semibold py-2">
                        <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('messages.login') }}
                    </button>
                </form>

                <hr>
                <p class="text-center mb-3 small">
                    {{ __('messages.no_account') }}
                    <a href="{{ route('register') }}" class="text-success fw-semibold">{{ __('messages.register') }}</a>
                </p>

                <div class="bg-light rounded-3 p-3 small">
                    <div class="fw-semibold text-muted mb-2"><i class="bi bi-lightning-charge-fill text-warning me-1"></i>Quick Fill Demo Account:</div>
                    <div class="d-flex flex-wrap gap-1">
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill" onclick="fillDemo('admin@thriftly.test')">
                            @admin_thriftly
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill" onclick="fillDemo('nadia@thriftly.test')">
                            @nadia_thrift
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" onclick="fillDemo('budi@thriftly.test')">
                            @budi_s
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
