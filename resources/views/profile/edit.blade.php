@extends('layouts.app')

@section('title', __('messages.edit_profile'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
        </a>
        <div class="card overflow-hidden">
            {{-- Live Cover Banner & Avatar Preview --}}
            <div class="profile-banner-wrap">
                <img id="bannerPreview" src="{{ $user->bannerUrl() }}" alt="Banner">
            </div>

            <div class="card-body p-4 pt-0">
                <div class="d-flex align-items-end gap-3 mb-4">
                    <img id="avatarPreview" src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="profile-avatar-lg">
                    <div class="pb-1">
                        <h5 class="fw-bold mb-0">{{ '@' . $user->name }}</h5>
                        <small class="text-muted">{{ $user->email }}</small>
                    </div>
                </div>

                <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="avatar" class="form-label fw-semibold">{{ __('messages.profile_avatar') }}</label>
                            <input type="file" name="avatar" id="avatar" accept="image/*"
                                   class="form-control form-control-sm @error('avatar') is-invalid @enderror">
                            @error('avatar')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($user->avatar)
                                <div class="form-check mt-2">
                                    <input type="checkbox" name="reset_avatar" id="reset_avatar" value="1" class="form-check-input">
                                    <label for="reset_avatar" class="form-check-label small text-muted">{{ __('messages.reset_to_default') }}</label>
                                </div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="banner" class="form-label fw-semibold">{{ __('messages.profile_banner') }}</label>
                            <input type="file" name="banner" id="banner" accept="image/*"
                                   class="form-control form-control-sm @error('banner') is-invalid @enderror">
                            @error('banner')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            @if($user->banner)
                                <div class="form-check mt-2">
                                    <input type="checkbox" name="reset_banner" id="reset_banner" value="1" class="form-check-input">
                                    <label for="reset_banner" class="form-check-label small text-muted">{{ __('messages.reset_to_default') }}</label>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label fw-semibold">{{ __('messages.phone') }}</label>
                        <input type="text" name="phone" id="phone" value="{{ old('phone', $user->phone) }}"
                               class="form-control @error('phone') is-invalid @enderror" required>
                        @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-4">
                        <label for="bio" class="form-label fw-semibold">{{ __('messages.bio') }}</label>
                        <textarea name="bio" id="bio" rows="3" maxlength="250"
                                  placeholder="{{ __('messages.bio_placeholder') }}"
                                  class="form-control @error('bio') is-invalid @enderror">{{ old('bio', $user->bio) }}</textarea>
                        @error('bio')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            {{ __('messages.save') }}
                        </button>
                        <a href="{{ $user->isAdmin() ? route('admin.dashboard') : route('member.dashboard') }}" class="btn btn-outline-secondary px-4">
                            {{ __('messages.cancel') }}
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.getElementById('avatar').addEventListener('change', function (e) {
    if (e.target.files[0]) document.getElementById('avatarPreview').src = URL.createObjectURL(e.target.files[0]);
});
document.getElementById('banner').addEventListener('change', function (e) {
    if (e.target.files[0]) document.getElementById('bannerPreview').src = URL.createObjectURL(e.target.files[0]);
});
</script>
@endpush
