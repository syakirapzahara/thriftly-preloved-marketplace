@extends('layouts.app')

@section('title', __('messages.edit_offer'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">{{ __('messages.edit_offer') }}</h5>
            </div>
            <div class="card-body p-4">
                <div class="mb-3 p-3 bg-light rounded-3">
                    <div class="fw-semibold">{{ $offer->product->title }}</div>
                    <div class="small text-muted">{{ __('messages.original_price') }}: <strong>{{ $offer->product->formattedPrice() }}</strong></div>
                </div>

                <form action="{{ route('buyer.offers.update', $offer) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="offered_price" class="form-label fw-semibold">{{ __('messages.offered_price') }}</label>
                        <input type="number" name="offered_price" id="offered_price"
                               value="{{ old('offered_price', $offer->offered_price) }}"
                               min="{{ $minOffer }}" max="{{ $offer->product->price - 1 }}"
                               class="form-control @error('offered_price') is-invalid @enderror" required>
                        <div class="form-text">{{ __('messages.offer_min_hint', ['min' => 'Rp ' . number_format($minOffer, 0, ',', '.')]) }}</div>
                        @error('offered_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">{{ __('messages.offer_message') }}</label>
                        <textarea name="message" id="message" rows="3"
                                  class="form-control @error('message') is-invalid @enderror">{{ old('message', $offer->message) }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success rounded-pill px-4">{{ __('messages.update') }}</button>
                        <a href="{{ route('buyer.offers.index') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
