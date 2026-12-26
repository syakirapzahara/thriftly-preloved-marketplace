@extends('layouts.app')

@section('title', $product->title)

@section('content')
<nav aria-label="breadcrumb" class="mb-3">
    <ol class="breadcrumb small mb-0">
        <li class="breadcrumb-item"><a href="{{ route('catalog.index') }}" class="text-success text-decoration-none">{{ __('messages.catalog') }}</a></li>
        <li class="breadcrumb-item"><a href="{{ route('catalog.index', ['category' => $product->category_id]) }}" class="text-success text-decoration-none">{{ $product->category->localized_name }}</a></li>
        <li class="breadcrumb-item active text-truncate" style="max-width: 240px;">{{ $product->title }}</li>
    </ol>
</nav>

<div class="card shadow-sm mb-4">
    <div class="card-body p-4">
        <div class="row g-4">
            <div class="col-md-5">
                @php $gallery = $product->allImageUrls(); @endphp
                @if(count($gallery) > 1)
                    <div id="productCarousel" class="carousel slide mb-2" data-bs-ride="false">
                        <div class="carousel-inner rounded-3 border">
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
                        <span class="badge {{ $product->gradeBadgeClass() }} position-absolute top-0 start-0 m-3 fs-6 shadow-sm" style="z-index: 3;">
                            <i class="bi bi-patch-check-fill me-1"></i>{{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                        <span class="badge badge-overlay-dark position-absolute bottom-0 end-0 m-3" style="z-index: 3;">
                            <i class="bi bi-images me-1"></i>{{ count($gallery) }}
                        </span>
                    </div>

                    <div class="d-flex flex-wrap gap-2">
                        @foreach($gallery as $idx => $imgUrl)
                            <img src="{{ $imgUrl }}" alt="Thumb {{ $idx + 1 }}"
                                 class="gallery-thumb {{ $idx === 0 ? 'active' : '' }}"
                                 data-bs-target="#productCarousel" data-bs-slide-to="{{ $idx }}"
                                 onclick="document.querySelectorAll('.gallery-thumb').forEach(t => t.classList.remove('active')); this.classList.add('active');">
                        @endforeach
                    </div>
                @else
                    <div class="position-relative">
                        <img src="{{ $gallery[0] }}" alt="{{ $product->title }}" class="product-detail-img border">
                        <span class="badge {{ $product->gradeBadgeClass() }} position-absolute top-0 start-0 m-3 fs-6 shadow-sm">
                            <i class="bi bi-patch-check-fill me-1"></i>{{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                    </div>
                @endif
            </div>

            <div class="col-md-7 d-flex flex-column">
                <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="badge bg-light text-dark border">{{ $product->category->localized_name }}</span>
                    <span class="badge {{ $product->statusBadgeClass() }}">{{ __('messages.status_' . $product->status) }}</span>
                </div>

                <h3 class="fw-bold mb-2">{{ $product->title }}</h3>

                <div class="d-flex flex-wrap align-items-center gap-3 mb-3 small text-muted">
                    <span><i class="bi bi-tag me-1"></i>{{ __('messages.brand') }}: <strong class="text-dark">{{ $product->brand }}</strong></span>
                    <span><i class="bi bi-rulers me-1"></i>{{ __('messages.size') }}: <strong class="text-dark">{{ $product->size }}</strong></span>
                </div>

                <div class="d-flex align-items-center justify-content-between gap-2 p-2 px-3 bg-light rounded-3 mb-3">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $product->seller->avatarUrl() }}" alt="{{ $product->seller->name }}" class="avatar-img" style="width: 38px; height: 38px;">
                        <div class="small">
                            <div class="fw-semibold text-dark">{{ '@' . $product->seller->name }}</div>
                            <div class="text-muted">
                                @if($sellerStats['avg_rating'])
                                    <i class="bi bi-star-fill text-warning me-1"></i><strong>{{ $sellerStats['avg_rating'] }}</strong> ({{ $sellerStats['reviews_count'] }})
                                @else
                                    {{ __('messages.seller_no_rating') }}
                                @endif
                                &middot; {{ __('messages.seller_sold_count', ['count' => $sellerStats['sold_count']]) }}
                            </div>
                        </div>
                    </div>
                </div>

                @if($acceptedOffer)
                    <div class="mb-3">
                        <div class="text-muted text-decoration-line-through small">{{ $product->formattedPrice() }}</div>
                        <div class="fs-2 fw-bold text-success">{{ $acceptedOffer->formattedPrice() }}
                            <span class="badge badge-soft-success fs-6 align-middle ms-1">{{ __('messages.deal_price') }}</span>
                        </div>
                    </div>
                @else
                    <div class="fs-2 fw-bold text-success mb-3">{{ $product->formattedPrice() }}</div>
                @endif

                <div class="mb-3">
                    <h6 class="fw-bold mb-1">{{ __('messages.description') }}</h6>
                    <p class="text-secondary mb-0">{{ $product->description }}</p>
                </div>

                <div class="alert alert-light border rounded-3 mb-4">
                    <div class="fw-semibold small mb-1">
                        <i class="bi bi-info-circle text-success me-1"></i>{{ __('messages.grade_' . $product->condition_grade) }}
                    </div>
                    <div class="small text-muted">
                        <strong>{{ __('messages.defect_notes') }}:</strong>
                        {{ $product->defect_notes ?: __('messages.no_defects') }}
                    </div>
                </div>

                <div class="mt-auto">
                    @if($product->status === 'approved')
                        @auth
                            @if(auth()->user()->isMember() && $product->seller_id === auth()->id())
                                <div class="alert alert-light border d-flex justify-content-between align-items-center mb-0">
                                    <span class="small fw-semibold"><i class="bi bi-shop text-success me-1"></i>{{ __('messages.own_product_notice') }}</span>
                                    <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-warning rounded-pill px-3">
                                        <i class="bi bi-pencil-square me-1"></i>{{ __('messages.edit_product') }}
                                    </a>
                                </div>
                            @elseif(auth()->user()->isMember())
                                @if($acceptedOffer)
                                    <div class="alert alert-success py-2 px-3 small mb-3">
                                        <i class="bi bi-stars me-1"></i>{{ __('messages.offer_accepted_banner') }}
                                    </div>
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('buyer.checkout.show', ['product' => $product->id, 'offer_id' => $acceptedOffer->id]) }}" class="btn btn-success btn-lg rounded-pill px-4 flex-grow-1">
                                            <i class="bi bi-bag-check-fill me-1"></i>{{ __('messages.checkout_offer') }} ({{ $acceptedOffer->formattedPrice() }})
                                        </a>
                                        <a href="{{ route('chat.show', ['product' => $product->id, 'user' => $product->seller_id]) }}" class="btn btn-outline-dark btn-lg rounded-pill px-4">
                                            <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_seller') }}
                                        </a>
                                    </div>
                                @else
                                    <div class="d-flex flex-wrap gap-2">
                                        <a href="{{ route('buyer.checkout.show', $product) }}" class="btn btn-success btn-lg rounded-pill px-4 flex-grow-1">
                                            <i class="bi bi-bag-check-fill me-1"></i>{{ __('messages.buy_now') }}
                                        </a>

                                        @if(! $pendingOffer)
                                            <button type="button" class="btn btn-outline-success btn-lg rounded-pill px-4" data-bs-toggle="modal" data-bs-target="#makeOfferModal">
                                                <i class="bi bi-tag me-1"></i>{{ __('messages.make_offer') }}
                                            </button>
                                        @endif

                                        <a href="{{ route('chat.show', ['product' => $product->id, 'user' => $product->seller_id]) }}" class="btn btn-outline-dark btn-lg rounded-pill px-4">
                                            <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_seller') }}
                                        </a>
                                    </div>

                                    <div class="small text-muted mt-2">
                                        <i class="bi bi-info-circle me-1"></i>{{ __('messages.no_inapp_payment_badge') }}
                                    </div>

                                    @if($pendingOffer)
                                        <div class="alert alert-warning py-2 px-3 small mt-3 mb-0 d-flex justify-content-between align-items-center">
                                            <span><i class="bi bi-hourglass-split me-1"></i>{{ __('messages.offer_already_pending') }} (<strong>{{ $pendingOffer->formattedPrice() }}</strong>)</span>
                                            <a href="{{ route('buyer.offers.index') }}" class="btn btn-sm btn-outline-dark rounded-pill">{{ __('messages.my_offers') }}</a>
                                        </div>
                                    @endif
                                @endif
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-success btn-lg rounded-pill px-4 w-100">
                                <i class="bi bi-box-arrow-in-right me-1"></i>{{ __('messages.login_to_buy') }}
                            </a>
                        @endauth
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Make an Offer Modal (Carousell Style with 50% Anti-Lowball Guard) --}}
@auth
    @if(auth()->user()->isMember() && $product->seller_id !== auth()->id() && $product->status === 'approved' && ! $pendingOffer && ! $acceptedOffer)
        <div class="modal fade" id="makeOfferModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow">
                    <div class="modal-header bg-light">
                        <h5 class="modal-title fw-bold"><i class="bi bi-chat-dots text-success me-2"></i>{{ __('messages.make_offer') }}</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <form action="{{ route('buyer.offers.store', $product) }}" method="POST">
                        @csrf
                        <div class="modal-body">
                            <div class="d-flex align-items-center gap-3 p-2 bg-light rounded-3 mb-3">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width: 56px; height: 56px; object-fit: cover;" class="rounded">
                                <div>
                                    <div class="fw-semibold small">{{ $product->title }}</div>
                                    <div class="text-muted small">{{ __('messages.original_price') }}: <strong class="text-success">{{ $product->formattedPrice() }}</strong></div>
                                </div>
                            </div>

                            <div class="mb-2">
                                <label for="offered_price" class="form-label fw-semibold">{{ __('messages.offered_price') }}</label>
                                <input type="number" name="offered_price" id="offered_price" value="{{ old('offered_price') }}"
                                       min="{{ $minOffer }}" max="{{ $product->price - 1 }}"
                                       class="form-control form-control-lg @error('offered_price') is-invalid @enderror" required>
                                <div class="form-text">{{ __('messages.offer_min_hint', ['min' => 'Rp ' . number_format($minOffer, 0, ',', '.')]) }}</div>
                                @error('offered_price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="d-flex flex-wrap gap-2 mb-3">
                                @foreach([10, 15, 20] as $pct)
                                    @php $suggested = max($minOffer, (int) round($product->price * (1 - $pct / 100), -3)); @endphp
                                    @if($suggested < $product->price)
                                        <button type="button" class="btn btn-sm btn-outline-success rounded-pill offer-chip"
                                                onclick="document.getElementById('offered_price').value = {{ $suggested }}">
                                            -{{ $pct }}% (Rp {{ number_format($suggested, 0, ',', '.') }})
                                        </button>
                                    @endif
                                @endforeach
                            </div>

                            <div class="mb-2">
                                <label for="offer_message" class="form-label fw-semibold">{{ __('messages.offer_message') }}</label>
                                <textarea name="message" id="offer_message" rows="2" class="form-control"
                                          placeholder="{{ __('messages.offer_message_placeholder') }}">{{ old('message') }}</textarea>
                            </div>
                        </div>
                        <div class="modal-footer border-0">
                            <button type="button" class="btn btn-outline-secondary rounded-pill px-3" data-bs-dismiss="modal">{{ __('messages.cancel') }}</button>
                            <button type="submit" class="btn btn-success rounded-pill px-4">
                                <i class="bi bi-send-fill me-1"></i>{{ __('messages.submit_offer') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
@endauth

{{-- Seller Reviews Section (Carousell-style: reviews for the seller across past 1-of-1 sales) --}}
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
        <h6 class="mb-0 fw-bold">
            <i class="bi bi-star-fill text-warning me-2"></i>{{ __('messages.seller_reviews') }} ({{ '@' . $product->seller->name }})
        </h6>
        @if($sellerStats['avg_rating'])
            <span class="badge badge-soft-warning rounded-pill px-3">
                <i class="bi bi-star-fill me-1"></i>{{ $sellerStats['avg_rating'] }} / 5 ({{ $sellerStats['reviews_count'] }})
            </span>
        @endif
    </div>
    <div class="card-body">
        @forelse($sellerReviews as $review)
            <div class="border-bottom pb-3 mb-3">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <div class="d-flex align-items-center gap-2">
                        <img src="{{ $review->buyer->avatarUrl() }}" alt="{{ $review->buyer->name }}" class="avatar-img">
                        <strong>{{ '@' . $review->buyer->name }}</strong>
                        <span class="badge badge-soft-neutral small fw-normal">{{ __('messages.reviewed_item') }} {{ $review->product->title }}</span>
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
@if($errors->has('offered_price') || $errors->has('message'))
<script>
document.addEventListener('DOMContentLoaded', function () {
    const modalEl = document.getElementById('makeOfferModal');
    if (modalEl) new bootstrap.Modal(modalEl).show();
});
</script>
@endif
@endpush
