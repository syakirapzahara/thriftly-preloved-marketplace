@extends('layouts.app')

@section('title', 'Thriftly — ' . __('messages.app_tagline'))

@section('content')
@php
    $categoryIcons = [
        'jaket-outerwear' => 'bi-layers',
        'sepatu-sneakers' => 'bi-stars',
        'tas-ransel' => 'bi-backpack',
        'atasan-kemeja' => 'bi-tag',
        'buku-hobi' => 'bi-book',
        'elektronik' => 'bi-headphones',
    ];
@endphp

{{-- 1. Curated Thrift-Shop Editorial Hero --}}
<section class="landing-hero p-4 p-lg-4 mb-5">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <span class="eyebrow"><i class="bi bi-patch-check me-1"></i>{{ __('messages.landing_eyebrow') }} &middot; Grade A / B / C</span>

            <h1 class="hero-headline mb-2">
                {{ __('messages.landing_headline') }}
            </h1>

            <p class="text-muted small mb-3" style="max-width: 440px;">
                {{ __('messages.landing_subheadline') }}
            </p>

            {{-- Clean Integrated Search Bar --}}
            <form action="{{ route('catalog.index') }}" method="GET" class="mb-3" style="max-width: 440px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="{{ __('messages.search_placeholder') }}">
                    <button type="submit" class="btn btn-dark px-3">
                        {{ __('messages.filter') }}
                    </button>
                </div>
            </form>

            {{-- Clear Primary CTA + Quiet Text Link (No Competing Buttons) --}}
            <div class="d-flex flex-wrap align-items-center gap-3 mb-4">
                <a href="{{ route('catalog.index') }}" class="btn btn-success px-4">
                    <i class="bi bi-grid me-1"></i>{{ __('messages.explore_catalog') }}
                </a>
                @auth
                    @if(auth()->user()->isMember())
                        <a href="{{ route('seller.products.create') }}" class="text-link">
                            {{ __('messages.start_selling') }} &rarr;
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="text-link">
                        {{ __('messages.start_selling') }} &rarr;
                    </a>
                @endauth
            </div>

            {{-- Subtle Trust Metrics --}}
            <div class="d-flex flex-wrap gap-4 pt-3 border-top">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-patch-check text-success"></i>
                    <div>
                        <div class="fw-bold text-dark lh-1" style="font-size: 0.92rem;">{{ $stats['curated_products'] }}+</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.curated_items_stat') }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-people text-success"></i>
                    <div>
                        <div class="fw-bold text-dark lh-1" style="font-size: 0.92rem;">{{ $stats['active_members'] }}+</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.trusted_members_stat') }}</div>
                    </div>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-shield-check text-success"></i>
                    <div>
                        <div class="fw-bold text-dark lh-1" style="font-size: 0.92rem;">Rp 0</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.free_platform_stat') }}</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row g-2">
                @foreach($featuredProducts->take(4) as $item)
                    <div class="col-6">
                        <a href="{{ route('products.show', $item) }}" class="bento-tile text-decoration-none">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                            <span class="grade-tag grade-{{ $item->condition_grade }}">
                                {{ __('messages.grade_short_' . $item->condition_grade) }}
                            </span>
                            <span class="badge badge-overlay-dark position-absolute bottom-0 start-0 m-2">
                                {{ $item->formattedPrice() }}
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 2. Browse by Category (With Meaningful Category Icons) --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <span class="eyebrow">{{ __('messages.categories') }}</span>
            <h2 class="section-title">{{ __('messages.browse_categories') }}</h2>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-link">
            {{ __('messages.view_all_catalog') }} &rarr;
        </a>
    </div>

    <div class="row g-2 g-md-3">
        @foreach($categories as $category)
            @php $icon = $categoryIcons[$category->slug] ?? 'bi-box-seam'; @endphp
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('catalog.index', ['category' => $category->id]) }}" class="category-card d-block p-3 h-100">
                    <div class="category-icon-box">
                        <i class="bi {{ $icon }}"></i>
                    </div>
                    <div class="fw-semibold small mb-1 text-truncate">{{ $category->localized_name }}</div>
                    <div class="text-muted" style="font-size: 0.75rem;">
                        {{ __('messages.items_count', ['count' => $category->products_count]) }}
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- 3. Latest Curated Picks (Photo-First Cards Matching Catalog) --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <span class="eyebrow">{{ __('messages.landing_eyebrow') }}</span>
            <h2 class="section-title">{{ __('messages.latest_curated') }}</h2>
        </div>
        <a href="{{ route('catalog.index') }}" class="text-link">
            {{ __('messages.view_all_catalog') }} &rarr;
        </a>
    </div>

    <div class="row g-3">
        @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <div class="product-img-wrap">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
                        <span class="grade-tag grade-{{ $product->condition_grade }}">
                            {{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column">
                        <div class="product-meta text-truncate mb-1">
                            {{ $product->brand }} &middot; {{ $product->size }}
                        </div>
                        <a href="{{ route('products.show', $product) }}" class="product-title stretched-link mb-1" title="{{ $product->title }}">
                            {{ $product->title }}
                        </a>
                        <div class="product-meta text-truncate mb-2">
                            {{ $product->category->localized_name }}
                        </div>
                        <div class="product-card-footer">
                            <span class="product-price">{{ $product->formattedPrice() }}</span>
                            <span class="d-inline-flex align-items-center gap-1 overflow-hidden">
                                <img src="{{ $product->seller->avatarUrl() }}" alt="{{ $product->seller->name }}" class="avatar-img" style="width: 18px; height: 18px;">
                                <span class="product-meta text-truncate">{{ '@' . $product->seller->name }}</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. How Thriftly Works (Single Editorial Band with Subtle Step Icons) --}}
<section class="mb-5">
    <div class="mb-3">
        <span class="eyebrow">{{ __('messages.how_eyebrow') }}</span>
        <h2 class="section-title mb-1">{{ __('messages.how_it_works') }}</h2>
        <p class="text-muted small mb-0">{{ __('messages.how_it_works_sub') }}</p>
    </div>

    <div class="step-band p-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="step-num-clean">01</span>
                    <i class="bi bi-search text-muted"></i>
                </div>
                <h6 class="fw-bold mb-1">{{ __('messages.step1_title') }}</h6>
                <p class="small text-muted mb-0">{{ __('messages.step1_desc') }}</p>
            </div>
            <div class="col-md-4 step-col-divider">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="step-num-clean">02</span>
                    <i class="bi bi-chat-left-text text-muted"></i>
                </div>
                <h6 class="fw-bold mb-1">{{ __('messages.step2_title') }}</h6>
                <p class="small text-muted mb-0">{{ __('messages.step2_desc') }}</p>
            </div>
            <div class="col-md-4 step-col-divider">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="step-num-clean">03</span>
                    <i class="bi bi-hand-thumbs-up text-muted"></i>
                </div>
                <h6 class="fw-bold mb-1">{{ __('messages.step3_title') }}</h6>
                <p class="small text-muted mb-0">{{ __('messages.step3_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- 5. Transparent Condition Grading (Unified Spec Panel) --}}
<section class="mb-5">
    <div class="mb-3">
        <span class="eyebrow">{{ __('messages.grading_eyebrow') }}</span>
        <h2 class="section-title mb-1">{{ __('messages.grading_title') }}</h2>
        <p class="text-muted small mb-0">{{ __('messages.grading_sub') }}</p>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-patch-check-fill text-success"></i>
                        <span class="badge badge-soft-success">{{ __('messages.grade_short_A') }}</span>
                    </div>
                    <p class="small text-muted mb-0">{{ __('messages.grade_A_desc') }}</p>
                </div>
                <div class="col-md-4 step-col-divider">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-check-circle-fill" style="color: #3b6fb6;"></i>
                        <span class="badge badge-soft-info">{{ __('messages.grade_short_B') }}</span>
                    </div>
                    <p class="small text-muted mb-0">{{ __('messages.grade_B_desc') }}</p>
                </div>
                <div class="col-md-4 step-col-divider">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-info-circle-fill" style="color: #c27a1a;"></i>
                        <span class="badge badge-soft-warning">{{ __('messages.grade_short_C') }}</span>
                    </div>
                    <p class="small text-muted mb-0">{{ __('messages.grade_C_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. Single High-Contrast Closing Band --}}
<section class="landing-cta p-4 p-md-5 text-center mb-2">
    <h2 class="section-title mb-2" style="font-size: 1.35rem;">{{ __('messages.cta_title') }}</h2>
    <p class="small mb-4 mx-auto" style="max-width: 480px;">{{ __('messages.cta_subtitle') }}</p>
    <div class="d-flex justify-content-center flex-wrap gap-2">
        @auth
            @if(auth()->user()->isMember())
                <a href="{{ route('seller.products.create') }}" class="btn btn-success px-4">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.sell_item') }}
                </a>
            @endif
        @else
            <a href="{{ route('register') }}" class="btn btn-success px-4">
                <i class="bi bi-person-plus me-1"></i>{{ __('messages.register') }}
            </a>
        @endauth
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-dark px-4">
            {{ __('messages.explore_catalog') }}
        </a>
    </div>
</section>
@endsection
