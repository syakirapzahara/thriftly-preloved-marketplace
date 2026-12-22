@extends('layouts.app')

@section('title', $product->title)

@section('content')
<div class="mb-3">
    <a href="{{ route('home') }}" class="btn btn-sm btn-outline-secondary">&larr; {{ __('messages.back') }}</a>
</div>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-5">
                @if($product->imageUrl())
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" class="product-detail-img border">
                @else
                    <div class="img-placeholder rounded border" style="height: 320px;">
                        <span class="fs-5">{{ $product->brand }} — {{ $product->title }}</span>
                    </div>
                @endif
            </div>

            <div class="col-md-7">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge {{ $product->gradeBadgeClass() }}">{{ __('messages.grade_' . $product->condition_grade) }}</span>
                    <span class="badge bg-light text-dark border">{{ $product->category->localized_name }}</span>
                    <span class="badge {{ $product->statusBadgeClass() }}">{{ __('messages.status_' . $product->status) }}</span>
                </div>

                <h3 class="fw-bold mb-1">{{ $product->title }}</h3>
                <div class="text-muted small mb-3">
                    {{ __('messages.brand') }}: <strong>{{ $product->brand }}</strong> &middot;
                    {{ __('messages.size') }}: <strong>{{ $product->size }}</strong> &middot;
                    {{ __('messages.seller') }}: <strong>{{ $product->seller->name }}</strong>
                </div>

                <h4 class="text-success fw-bold mb-3">{{ $product->formattedPrice() }}</h4>

                <div class="mb-3">
                    <h6 class="fw-semibold mb-1">{{ __('messages.description') }}</h6>
                    <p class="mb-0">{{ $product->description }}</p>
                </div>

                <div class="alert alert-light border mb-3">
                    <strong class="d-block mb-1">{{ __('messages.defect_notes') }}:</strong>
                    <span class="small">{{ $product->defect_notes ?: __('messages.no_defects') }}</span>
                </div>

                @if($product->status === 'approved')
                    @auth
                        @if(auth()->user()->isMember() && $product->seller_id === auth()->id())
                            <div class="alert alert-light border d-flex justify-content-between align-items-center mb-0">
                                <span class="small fw-semibold">{{ __('messages.own_product_notice') }}</span>
                                <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-outline-warning">{{ __('messages.edit_product') }}</a>
                            </div>
                        @elseif(auth()->user()->isMember())
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <a href="{{ route('buyer.checkout.show', $product) }}" class="btn btn-success">
                                    {{ __('messages.buy_now') }}
                                </a>
                                @if($acceptedOffer)
                                    <a href="{{ route('buyer.checkout.show', ['product' => $product->id, 'offer_id' => $acceptedOffer->id]) }}" class="btn btn-primary">
                                        {{ __('messages.checkout_offer') }} ({{ $acceptedOffer->formattedPrice() }})
                                    </a>
                                @endif
                            </div>

                            @if(! $pendingOffer && ! $acceptedOffer)
                                <div class="border rounded p-3 bg-light">
                                    <h6 class="fw-semibold mb-2">{{ __('messages.make_offer') }}</h6>
                                    <form action="{{ route('buyer.offers.store', $product) }}" method="POST" class="row g-2">
                                        @csrf
                                        <div class="col-sm-5">
                                            <input type="number" name="offered_price" value="{{ old('offered_price') }}"
                                                   min="1000" max="{{ $product->price - 1 }}"
                                                   class="form-control form-control-sm @error('offered_price') is-invalid @enderror"
                                                   placeholder="{{ __('messages.offered_price') }}" required>
                                        </div>
                                        <div class="col-sm-5">
                                            <input type="text" name="message" value="{{ old('message') }}"
                                                   class="form-control form-control-sm"
                                                   placeholder="{{ __('messages.offer_message_placeholder') }}">
                                        </div>
                                        <div class="col-sm-2">
                                            <button type="submit" class="btn btn-sm btn-outline-success w-100">{{ __('messages.submit_offer') }}</button>
                                        </div>
                                    </form>
                                </div>
                            @elseif($pendingOffer)
                                <div class="alert alert-warning py-2 small mb-0">
                                    {{ __('messages.offer_already_pending') }} ({{ $pendingOffer->formattedPrice() }}) —
                                    <a href="{{ route('buyer.offers.index') }}" class="alert-link">{{ __('messages.my_offers') }}</a>
                                </div>
                            @endif
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-success">{{ __('messages.login_to_buy') }}</a>
                    @endauth
                @endif
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header bg-white">
        <h6 class="mb-0">{{ __('messages.reviews') }} ({{ $product->reviews->count() }})</h6>
    </div>
    <div class="card-body">
        @forelse($product->reviews as $review)
            <div class="border-bottom pb-2 mb-2">
                <div class="d-flex justify-content-between">
                    <strong>{{ $review->buyer->name }}</strong>
                    <span class="badge bg-warning text-dark">{{ $review->rating }} / 5 ★</span>
                </div>
                <p class="mb-1 small">{{ $review->comment }}</p>
                <small class="text-muted">{{ $review->created_at->format('d M Y') }}</small>
            </div>
        @empty
            <p class="text-muted small mb-0">{{ __('messages.no_reviews') }}</p>
        @endforelse
    </div>
</div>
@endsection
