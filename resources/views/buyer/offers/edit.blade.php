@extends('layouts.app')

@section('title', __('messages.edit_offer'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <a href="{{ route('buyer.offers.index') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.my_offers') }}
        </a>
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">{{ __('messages.edit_offer') }}</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3 p-3 border rounded" style="background-color: var(--thriftly-surface-subtle);">
                    <img src="{{ $offer->product->imageUrl() }}" alt="{{ $offer->product->title }}" style="width: 50px; height: 50px; object-fit: cover;" class="rounded border">
                    <div>
                        <div class="fw-semibold small">{{ $offer->product->title }}</div>
                        <div class="small text-muted">{{ __('messages.original_price') }}: <strong class="text-dark">{{ $offer->product->formattedPrice() }}</strong></div>
                    </div>
                </div>

                <form action="{{ route('buyer.offers.update', $offer) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-2">
                        <label for="offered_price" class="form-label fw-semibold">{{ __('messages.offered_price') }}</label>
                        <input type="number" name="offered_price" id="offered_price"
                               value="{{ old('offered_price', $offer->offered_price) }}"
                               min="{{ $minOffer }}" max="{{ $offer->product->price - 1 }}"
                               class="form-control @error('offered_price') is-invalid @enderror" required>
                        <div class="form-text">{{ __('messages.offer_min_hint', ['min' => 'Rp ' . number_format($minOffer, 0, ',', '.')]) }}</div>
                        @error('offered_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach([10, 15, 20] as $pct)
                            @php $suggested = max($minOffer, (int) round($offer->product->price * (1 - $pct / 100), -3)); @endphp
                            @if($suggested < $offer->product->price)
                                <button type="button" class="btn btn-sm btn-outline-secondary offer-chip"
                                        onclick="document.getElementById('offered_price').value = {{ $suggested }}">
                                    -{{ $pct }}% (Rp {{ number_format($suggested, 0, ',', '.') }})
                                </button>
                            @endif
                        @endforeach
                    </div>

                    <div class="mb-3">
                        <label for="message" class="form-label fw-semibold">{{ __('messages.offer_message') }}</label>
                        <textarea name="message" id="message" rows="3"
                                  class="form-control @error('message') is-invalid @enderror">{{ old('message', $offer->message) }}</textarea>
                        @error('message')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">{{ __('messages.update') }}</button>
                        <a href="{{ route('buyer.offers.index') }}" class="btn btn-outline-secondary px-4">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
