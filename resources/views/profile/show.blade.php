@extends('layouts.app')

@section('title', '@' . $user->name . ' — Thriftly')

@section('content')
<a href="{{ route('catalog.index') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.catalog') }}
</a>

{{-- Public Member Profile Cover Card --}}
<div class="card mb-4 overflow-hidden">
    <div class="profile-banner-wrap">
        <img src="{{ $user->bannerUrl() }}" alt="{{ $user->name }} banner">
    </div>

    <div class="card-body px-3 px-md-4 pt-0 pb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
            <div class="d-flex align-items-end gap-3">
                <img src="{{ $user->avatarUrl() }}" alt="{{ $user->name }}" class="profile-avatar-lg">
                <div class="pb-1">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h4 class="fw-bold mb-0">{{ '@' . $user->name }}</h4>
                        <span class="badge badge-soft-success">{{ __('messages.role_member') }}</span>
                    </div>
                    <div class="small text-muted mt-1">
                        @if($stats['avg_rating'])
                            <i class="bi bi-star-fill text-warning me-1"></i><strong class="text-dark">{{ $stats['avg_rating'] }}</strong> ({{ $stats['reviews_count'] }})
                        @else
                            {{ __('messages.seller_no_rating') }}
                        @endif
                        &middot; {{ __('messages.seller_sold_count', ['count' => $stats['sold_count']]) }}
                        &middot; {{ __('messages.joined_since', ['date' => $user->created_at->format('M Y')]) }}
                    </div>
                </div>
            </div>

            @auth
                @if(auth()->id() === $user->id)
                    <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary px-3">
                        <i class="bi bi-sliders me-1"></i>{{ __('messages.edit_profile') }}
                    </a>
                @endif
            @endauth
        </div>

        @if($user->bio)
            <p class="small text-secondary mb-0 mt-2">{{ $user->bio }}</p>
        @endif
    </div>
</div>

{{-- Tabs: Active Listings & Seller Reviews --}}
<ul class="nav nav-underline-clean mb-4" id="publicProfileTabs" role="tablist">
    <li class="nav-item" role="presentation">
        <button class="nav-link active" id="listings-tab" data-bs-toggle="tab" data-bs-target="#listings-pane" type="button" role="tab">
            <i class="bi bi-grid me-1"></i>{{ __('messages.public_profile_listings') }}
            <span class="badge badge-soft-neutral ms-1">{{ $stats['active_listings'] }}</span>
        </button>
    </li>
    <li class="nav-item" role="presentation">
        <button class="nav-link" id="reviews-tab" data-bs-toggle="tab" data-bs-target="#reviews-pane" type="button" role="tab">
            <i class="bi bi-star me-1"></i>{{ __('messages.seller_reviews') }}
            <span class="badge badge-soft-neutral ms-1">{{ $stats['reviews_count'] }}</span>
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="listings-pane" role="tabpanel">
        <div class="row g-3">
            @forelse($products as $product)
                <div class="col-6 col-md-4 col-lg-3">
                    <div class="card product-card h-100">
                        <div class="product-img-wrap">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
                            <span class="grade-tag grade-{{ $product->condition_grade }}">
                                {{ __('messages.grade_short_' . $product->condition_grade) }}
                            </span>
                            @if(($product->images_count ?? 0) > 1)
                                <span class="badge badge-overlay-dark position-absolute bottom-0 end-0 m-2" style="font-size: 0.66rem;">
                                    <i class="bi bi-images me-1"></i>{{ $product->images_count }}
                                </span>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <div class="product-meta text-truncate mb-1">{{ $product->metaLine() }}</div>
                            <a href="{{ route('products.show', $product) }}" class="product-title stretched-link mb-1" title="{{ $product->title }}">
                                {{ $product->title }}
                            </a>
                            <div class="product-meta text-truncate mb-2">{{ $product->category->localized_name }}</div>
                            <div class="product-card-footer">
                                <span class="product-price">{{ $product->formattedPrice() }}</span>
                                <span class="product-meta">{{ $product->created_at->diffForHumans() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card text-center py-5 text-muted small">
                        <i class="bi bi-bag fs-2 d-block mb-2"></i>
                        {{ __('messages.no_products') }}
                    </div>
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $products->links() }}</div>
    </div>

    <div class="tab-pane fade" id="reviews-pane" role="tabpanel">
        <div class="card">
            <div class="card-body">
                @forelse($reviews as $review)
                    <div class="{{ ! $loop->last ? 'border-bottom pb-3 mb-3' : '' }}">
                        <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <img src="{{ $review->buyer->avatarUrl() }}" alt="{{ $review->buyer->name }}" class="avatar-img">
                                <a href="{{ route('users.show', $review->buyer->name) }}" class="fw-semibold small text-dark text-decoration-none">
                                    {{ '@' . $review->buyer->name }}
                                </a>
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
                    <p class="text-muted small mb-0 text-center py-3">{{ __('messages.no_seller_reviews') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
