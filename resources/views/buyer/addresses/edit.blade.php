@extends('layouts.app')

@section('title', __('messages.edit_address'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <a href="{{ route('buyer.addresses.index') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.my_addresses') }}
        </a>
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">{{ __('messages.edit_address') }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('buyer.addresses.update', $address) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="recipient_name" class="form-label">{{ __('messages.recipient_name') }}</label>
                            <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name', $address->recipient_name) }}"
                                   class="form-control @error('recipient_name') is-invalid @enderror" required>
                            @error('recipient_name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="phone" class="form-label">{{ __('messages.phone') }}</label>
                            <input type="text" name="phone" id="phone" value="{{ old('phone', $address->phone) }}"
                                   class="form-control @error('phone') is-invalid @enderror" required>
                            @error('phone')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address_line" class="form-label">{{ __('messages.address_line') }}</label>
                        <textarea name="address_line" id="address_line" rows="3"
                                  class="form-control @error('address_line') is-invalid @enderror" required>{{ old('address_line', $address->address_line) }}</textarea>
                        @error('address_line')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-7 mb-3">
                            <label for="city" class="form-label">{{ __('messages.city') }}</label>
                            <input type="text" name="city" id="city" value="{{ old('city', $address->city) }}"
                                   class="form-control @error('city') is-invalid @enderror" required>
                            @error('city')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-5 mb-3">
                            <label for="postal_code" class="form-label">{{ __('messages.postal_code') }}</label>
                            <input type="text" name="postal_code" id="postal_code" value="{{ old('postal_code', $address->postal_code) }}"
                                   class="form-control @error('postal_code') is-invalid @enderror" required>
                            @error('postal_code')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="form-check mb-3">
                        <input type="checkbox" name="is_default" id="is_default" value="1" class="form-check-input" {{ old('is_default', $address->is_default) ? 'checked' : '' }}>
                        <label for="is_default" class="form-check-label">{{ __('messages.set_default') }}</label>
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">{{ __('messages.update') }}</button>
                        <a href="{{ route('buyer.addresses.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
