@extends('layouts.app')

@section('title', $product->title)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-muted text-decoration-none">{{ __('messages.catalog') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['category' => $product->category_id]) }}" class="text-muted text-decoration-none">{{ $product->category->localized_name }}</a></li>
        <li class="breadcrumb-item active text-dark text-truncate" style="max-width: 260px;">{{ $product->title }}</li>
    </ol>
</nav>

<div class="card mb-4">
    <div class="card-body p-3 p-md-4">
        <div class="row g-4">
            {{-- Left: Product Photo Gallery --}}
            <div class="col-md-5">
                @php $gallery = $product->allImageUrls(); @endphp
                @if(count($gallery) > 1)
                    <div id="productCarousel" class="carousel slide mb-2" data-bs-ride="false">
                        <div class="carousel-inner rounded border">
                            @foreach($gallery as $idx => $imgUrl)
                                <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                    <img src="{{ $imgUrl }}" alt="{{ $product->title }} #{{ $idx + 1 }}" class="product-detail-img d-block w-100" style="border-radius: 0;">
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#productCarousel" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#productCarousel" data-bs-slide="next">
                            <span class="carousel-control-next-icon bg-dark rounded-circle p-2" aria-hidden="true"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                        <span class="grade-tag grade-{{ $product->condition_grade }}" style="z-index: 3;">
                            {{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                        <span class="badge badge-overlay-dark position-absolute bottom-0 end-0 m-2" style="z-index: 3;">
                            <span id="carouselCounter">1</span> / {{ count($gallery) }}
                        </span>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($gallery as $idx => $imgUrl)
                            <img src="{{ $imgUrl }}" alt="Photo {{ $idx + 1 }}"
                                 class="gallery-thumb {{ $idx === 0 ? 'active' : '' }}"
                                 data-bs-target="#productCarousel" data-bs-slide-to="{{ $idx }}">
                        @endforeach
                    </div>
                @else
                    <div class="position-relative">
                        <img src="{{ $gallery[0] }}" alt="{{ $product->title }}" class="product-detail-img border">
                        <span class="grade-tag grade-{{ $product->condition_grade }}">
                            {{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                    </div>
                @endif

                {{-- Balanced Direct-Deal Reassurance Box under Gallery --}}
                <div class="p-3 rounded border mt-3 small" style="background-color: var(--thriftly-surface-subtle);">
                    <div class="fw-semibold text-dark mb-1">
                        <i class="bi bi-shield-check text-success me-1"></i>{{ __('messages.platform_disclaimer_title') }}
                    </div>
                    <div class="text-muted" style="font-size: 0.77rem; line-height: 1.45;">
                        {{ __('messages.buyer_protection_note') }}
                    </div>
                </div>
            </div>

            {{-- Right: Product Details & Action Stack --}}
            <div class="col-md-7 d-flex flex-column">
                <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                    <span class="badge {{ $product->gradeBadgeClass() }}">{{ __('messages.grade_short_' . $product->condition_grade) }}</span>
                    <span class="badge {{ $product->statusBadgeClass() }}">{{ __('messages.status_' . $product->status) }}</span>
                    <span class="small text-muted">{{ $product->category->localized_name }}</span>
                </div>

                <h3 class="fw-bold mb-2" style="letter-spacing: -0.02em;">{{ $product->title }}</h3>

                @if($acceptedOffer)
                    <div class="mb-3">
                        <div class="text-muted text-decoration-line-through small">{{ $product->formattedPrice() }}</div>
                        <div class="d-flex align-items-center gap-2">
                            <span class="fs-3 fw-bold text-success">{{ $acceptedOffer->formattedPrice() }}</span>
                            <span class="badge badge-soft-success">{{ __('messages.deal_price') }}</span>
                        </div>
                    </div>
                @else
                    <div class="fs-3 fw-bold text-success mb-3">{{ $product->formattedPrice() }}</div>
                @endif

                {{-- Structured Specification Grid --}}
                <div class="spec-grid mb-3">
                    <div>
                        <div class="spec-label"><i class="bi bi-tag me-1"></i>{{ __('messages.brand') }}</div>
                        <div class="spec-value">{{ $product->brand ?: __('messages.no_brand_fallback') }}</div>
                    </div>
                    @if($product->size)
                        <div>
                            <div class="spec-label"><i class="bi bi-rulers me-1"></i>{{ __('messages.size') }}</div>
                            <div class="spec-value">{{ $product->size }}</div>
                        </div>
                    @endif
                    <div>
                        <div class="spec-label"><i class="bi bi-patch-check me-1"></i>{{ __('messages.grade') }}</div>
                        <div class="spec-value">{{ __('messages.grade_' . $product->condition_grade) }}</div>
                    </div>
                    <div>
                        <div class="spec-label"><i class="bi bi-info-circle me-1"></i>{{ __('messages.defect_notes') }}</div>
                        <div class="small text-secondary">{{ $product->defect_notes ?: __('messages.no_defects') }}</div>
                    </div>
                </div>

                {{-- Description --}}
                <div class="mb-3">
                    <div class="spec-label mb-1">{{ __('messages.description') }}</div>
                    <p class="small text-secondary mb-0" style="white-space: pre-line;">{{ $product->description }}</p>
                </div>

                {{-- Clickable Seller Profile Card --}}
                <a href="{{ route('users.show', $product->seller->name) }}"
                   class="d-flex align-items-center justify-content-between gap-2 p-3 border rounded mb-4 text-decoration-none text-dark"
                   style="background-color: var(--thriftly-surface-subtle);">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $product->seller->avatarUrl() }}" alt="{{ $product->seller->name }}" class="avatar-img" style="width: 38px; height: 38px;">
                        <div class="small">
                            <div class="fw-semibold text-dark">{{ '@' . $product->seller->name }}</div>
                            <div class="text-muted">
                                @if($sellerStats['avg_rating'])
                                    <i class="bi bi-star-fill text-warning me-1"></i><strong class="text-dark">{{ $sellerStats['avg_rating'] }}</strong> ({{ $sellerStats['reviews_count'] }})
                                @else
                                    {{ __('messages.seller_no_rating') }}
                                @endif
                                &middot; {{ __('messages.seller_sold_count', ['count' => $sellerStats['sold_count']]) }}
                            </div>
                        </div>
                    </div>
                    <span class="small fw-semibold text-success flex-shrink-0">
                        {{ __('messages.view_profile') }} <i class="bi bi-chevron-right"></i>
                    </span>
                </a>

                {{-- Clear Action Stack --}}
                <div class="mt-auto">
                    @if($product->status === 'approved')
                        @auth
                            @if(auth()->user()->isMember() && $product->seller_id === auth()->id())
                                <div class="d-flex justify-content-between align-items-center p-3 border rounded bg-light">
                                    <span class="small fw-medium text-secondary">{{ __('messages.own_product_notice') }}</span>
                                    <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-outline-dark px-3">
                                        {{ __('messages.edit_product') }}
                                    </a>
                                </div>
                            @elseif(auth()->user()->isMember())
                                @if($acceptedOffer)
                                    <div class="alert alert-soft-success py-2 px-3 small mb-2">
                                        <i class="bi bi-check-circle me-1"></i>{{ __('messages.offer_accepted_banner') }}
                                    </div>
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('buyer.checkout.show', ['product' => $product->id, 'offer_id' => $acceptedOffer->id]) }}" class="btn btn-success py-2 fw-semibold">
                                            {{ __('messages.checkout_offer') }} ({{ $acceptedOffer->formattedPrice() }})
                                        </a>
                                        <a href="{{ route('chat.show', ['product' => $product->id, 'user' => $product->seller_id]) }}" class="btn btn-outline-secondary py-2">
                                            <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_seller') }}
                                        </a>
                                    </div>
                                @else
                                    <div class="d-grid gap-2">
                                        <a href="{{ route('buyer.checkout.show', $product) }}" class="btn btn-success py-2 fw-semibold">
                                            <i class="bi bi-bag-check me-1"></i>{{ __('messages.buy_now') }}
                                        </a>

                                        <div class="row g-2">
                                            @if(! $pendingOffer)
                                                <div class="col-6">
                                                    <button type="button" class="btn btn-outline-success w-100 py-2" data-bs-toggle="modal" data-bs-target="#makeOfferModal">
                                                        <i class="bi bi-tag me-1"></i>{{ __('messages.make_offer') }}
                                                    </button>
                                                </div>
                                                <div class="col-6">
                                                    <a href="{{ route('chat.show', ['product' => $product->id, 'user' => $product->seller_id]) }}" class="btn btn-outline-secondary w-100 py-2">
                                                        <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_seller') }}
                                                    </a>
                                                </div>
                                            @else
                                                <div class="col-12">
                                                    <a href="{{ route('chat.show', ['product' => $product->id, 'user' => $product->seller_id]) }}" class="btn btn-outline-secondary w-100 py-2">
                                                        <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_seller') }}
                                                    </a>
                                                </div>
                                            @endif
                                        </div>
                                    </div>

                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-shield-check me-1 text-success"></i>{{ __('messages.no_inapp_payment_badge') }}
                                    </div>

                                    @if($pendingOffer)
                                        <div class="alert alert-warning border-0 py-2 px-3 small mt-3 mb-0 d-flex justify-content-between align-items-center">
                                            <span>{{ __('messages.offer_already_pending') }} (<strong>{{ $pendingOffer->formattedPrice() }}</strong>)</span>
                                            <a href="{{ route('buyer.offers.index') }}" class="btn btn-sm btn-outline-dark">{{ __('messages.my_offers') }}</a>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-success py-2 w-100 fw-semibold">
                                {{ __('messages.login_to_buy') }}
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Make an Offer Modal (50% Anti-Lowball Guard) --}}
@auth
    @if(auth()->user()->isMember() && $product->seller_id !== auth()->id() && $product->status === 'approved' && ! $pendingOffer && ! $acceptedOffer)
        <div class="modal fade" id="makeOfferModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border shadow-sm">
                    <div class="modal-header bg-white py-3">
                        <h6 class="modal-title fw-bold mb-0">{{ __('messages.make_offer') }}</h6>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('buyer.offers.store', $product) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="d-flex align-items-center gap-3 p-2 border rounded mb-3" style="background-color: var(--thriftly-surface-subtle);">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width: 52px; height: 52px; object-fit: cover;" class="rounded">
                                <div class="overflow-hidden">
                                    <div class="fw-semibold small text-truncate">{{ $product->title }}</div>
                                    <div class="text-muted small">{{ __('messages.original_price') }}: <strong class="text-dark">{{ $product->formattedPrice() }}</strong></div>
                                </div>
                            </div>

                            <div class="mb-2">
                                <label for="offered_price" class="form-label small fw-semibold">{{ __('messages.offered_price') }}</label>
                                <input type="number" name="offered_price" id="offered_price" value="{{ old('offered_price') }}"
                                       min="{{ $minOffer }}" max="{{ $product->price - 1 }}"
                                       class="form-control @error('offered_price') is-invalid @enderror" required>
                                <div class="form-text">{{ __('messages.offer_min_hint', ['min' => 'Rp ' . number_format($minOffer, 0, ',', '.')]) }}</div>
                                @error('offered_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach([10, 15, 20] as $pct)
                                    @php $suggested = max($minOffer, (int) round($product->price * (1 - $pct / 100), -3)); @endphp
                                    @if($suggested < $product->price)
                                        <button type="button" class="btn btn-sm btn-outline-secondary offer-chip"
                                                onclick="document.getElementById('offered_price').value = {{ $suggested }}">
                                            -{{ $pct }}% (Rp {{ number_format($suggested, 0, ',', '.') }})
                                        </button>
                                    @endif
                                @endforeach
                            </div>

                            <div class="mb-0">
                                <label for="offer_message" class="form-label small fw-semibold">{{ __('messages.offer_message') }}</label>
                                <textarea name="message" id="offer_message" rows="2" class="form-control"
                                          placeholder="{{ __('messages.offer_message_placeholder') }}">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0 bg-light py-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary px-3" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="btn btn-sm btn-success px-4">{{ __('messages.submit_offer') }}</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endauth

{{-- Seller Reviews Section --}}
<div class="card">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h6 class="mb-0 fw-bold">
            {{ __('messages.seller_reviews') }} &middot; {{ '@' . $product->seller->name }}
        </h6>
        @if($sellerStats['avg_rating'])
            <span class="badge badge-soft-warning">
                <i class="bi bi-star-fill me-1"></i>{{ $sellerStats['avg_rating'] }} / 5 ({{ $sellerStats['reviews_count'] }})
            </span>
        @endif
    </div>
    <div class="card-body">
        @forelse($sellerReviews as $review)
            <div class="{{ ! $loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <img src="{{ $review->buyer->avatarUrl() }}" alt="{{ $review->buyer->name }}" class="avatar-img">
                        <strong class="small">{{ '@' . $review->buyer->name }}</strong>
                        <span class="badge badge-soft-neutral fw-normal">{{ __('messages.reviewed_item') }} {{ $review->product->title }}</span>
                    </div>
                    <div class="text-warning small flex-shrink-0">
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi {{ $i <= $review->rating ? 'bi-star-fill' : 'bi-star' }}"></i>
                        @endfor
                    </div>
                </div>
                <p class="mb-1 small text-secondary ps-4 ms-2">{{ $review->comment }}</p>
                <small class="text-muted ps-4 ms-2">{{ $review->created_at->format('d M Y') }}</small>
            </div>
        @empty
            <p class="text-muted small mb-0 text-center py-2">{{ __('messages.no_seller_reviews') }}</p>
        @endforelse
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const carousel = document.getElementById('productCarousel');
    const counter = document.getElementById('carouselCounter');
    const thumbs = document.querySelectorAll('.gallery-thumb');

    if (carousel && thumbs.length > 0) {
        carousel.addEventListener('slid.bs.carousel', function (e) {
            thumbs.forEach((t, idx) => t.classList.toggle('active', idx === e.to));
            if (counter) counter.textContent = String(e.to + 1);
        });
    }

    @if($errors->has('offered_price') || $errors->has('message'))
        const modalEl = document.getElementById('makeOfferModal');
        if (modalEl) new bootstrap.Modal(modalEl).show();
    @endif
});
</script>
@endpush
