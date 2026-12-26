@extends('layouts.app')

@section('title', 'Thriftly — ' . __('messages.app_tagline'))

@section('content')
{{-- 1. Calm, Zoomed-Out Editorial Hero --}}
<section class="landing-hero p-4 mb-4">
    <div class="row align-items-center g-4">
        <div class="col-lg-6">
            <div class="text-uppercase fw-bold text-success mb-2" style="font-size: 0.7rem; letter-spacing: 0.07em;">
                {{ __('messages.curated_verified') }} &middot; Grade A / B / C
            </div>

            <h1 class="hero-headline mb-2">
                {{ __('messages.landing_headline') }}
            </h1>

            <p class="text-muted small mb-3" style="max-width: 440px;">
                {{ __('messages.landing_subheadline') }}
            </p>

            {{-- Clean Search Bar --}}
            <form action="{{ route('catalog.index') }}" method="GET" class="mb-3" style="max-width: 440px;">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-start-0"
                           placeholder="{{ __('messages.search_placeholder') }}">
                    <button type="submit" class="btn btn-success px-3">
                        {{ __('messages.filter') }}
                    </button>
                </div>
            </form>

            <div class="d-flex flex-wrap align-items-center gap-2 mb-3">
                <a href="{{ route('catalog.index') }}" class="btn btn-dark px-3">
                    {{ __('messages.explore_catalog') }}
                </a>
                @auth
                    @if(auth()->user()->isMember())
                        <a href="{{ route('seller.products.create') }}" class="btn btn-outline-secondary px-3">
                            <i class="bi bi-plus-lg me-1"></i>{{ __('messages.start_selling') }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-outline-secondary px-3">
                        {{ __('messages.start_selling') }}
                    </a>
                @endauth
            </div>

            <div class="d-flex flex-wrap gap-4 pt-3 border-top">
                <div>
                    <div class="fw-bold text-dark lh-1" style="font-size: 0.95rem;">{{ $stats['curated_products'] }}+</div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">{{ __('messages.curated_items_stat') }}</div>
                </div>
                <div>
                    <div class="fw-bold text-dark lh-1" style="font-size: 0.95rem;">{{ $stats['active_members'] }}+</div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">{{ __('messages.trusted_members_stat') }}</div>
                </div>
                <div>
                    <div class="fw-bold text-success lh-1" style="font-size: 0.95rem;">Rp 0</div>
                    <div class="text-muted mt-1" style="font-size: 0.73rem;">{{ __('messages.free_platform_stat') }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row g-2">
                @foreach($featuredProducts->take(4) as $item)
                    <div class="col-6">
                        <a href="{{ route('products.show', $item) }}" class="bento-tile text-decoration-none">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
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

{{-- 2. Browse by Category (Clean 6-Column Grid) --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h5 class="fw-bold mb-0">{{ __('messages.browse_categories') }}</h5>
        <a href="{{ route('catalog.index') }}" class="small text-success text-decoration-none fw-semibold">
            {{ __('messages.view_all_catalog') }} &rarr;
        </a>
    </div>

    <div class="row g-2 g-md-3">
        @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg-2">
                <a href="{{ route('catalog.index', ['category' => $category->id]) }}" class="category-card d-block p-3 h-100">
                    <div class="fw-semibold small mb-1 text-truncate">{{ $category->localized_name }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        {{ __('messages.items_count', ['count' => $category->products_count]) }}
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- 3. Latest Curated Picks (Clean Entirely-Clickable Product Cards) --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-baseline mb-3">
        <h5 class="fw-bold mb-0">{{ __('messages.latest_curated') }}</h5>
        <a href="{{ route('catalog.index') }}" class="small text-success text-decoration-none fw-semibold">
            {{ __('messages.view_all_catalog') }} &rarr;
        </a>
    </div>

    <div class="row g-3">
        @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card h-100">
                    <div class="product-img-wrap">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
                        <span class="badge badge-overlay-light position-absolute top-0 start-0 m-2">
                            {{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                    </div>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="text-muted mb-1 text-truncate" style="font-size: 0.78rem;">
                            {{ $product->brand }} &middot; {{ $product->size }}
                        </div>
                        <a href="{{ route('products.show', $product) }}" class="stretched-link text-decoration-none text-dark fw-semibold mb-2 text-truncate" title="{{ $product->title }}">
                            {{ $product->title }}
                        </a>
                        <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                            <span class="fw-bold text-success">{{ $product->formattedPrice() }}</span>
                            <span class="text-muted text-truncate" style="font-size: 0.76rem;">{{ '@' . $product->seller->name }}</span>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. How Thriftly Works (Single Editorial Band — No Card Spam) --}}
<section class="mb-5">
    <div class="mb-3">
        <h5 class="fw-bold mb-1">{{ __('messages.how_it_works') }}</h5>
        <p class="text-muted small mb-0">{{ __('messages.how_it_works_sub') }}</p>
    </div>

    <div class="step-band p-4">
        <div class="row g-4">
            <div class="col-md-4">
                <div class="step-num-clean mb-1">01</div>
                <h6 class="fw-bold mb-1">{{ __('messages.step1_title') }}</h6>
                <p class="small text-muted mb-0">{{ __('messages.step1_desc') }}</p>
            </div>
            <div class="col-md-4 border-md-start">
                <div class="step-num-clean mb-1">02</div>
                <h6 class="fw-bold mb-1">{{ __('messages.step2_title') }}</h6>
                <p class="small text-muted mb-0">{{ __('messages.step2_desc') }}</p>
            </div>
            <div class="col-md-4">
                <div class="step-num-clean mb-1">03</div>
                <h6 class="fw-bold mb-1">{{ __('messages.step3_title') }}</h6>
                <p class="small text-muted mb-0">{{ __('messages.step3_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- 5. Transparent Condition Grading (Unified 3-Column Spec Panel) --}}
<section class="mb-5">
    <div class="mb-3">
        <h5 class="fw-bold mb-1">{{ __('messages.grading_title') }}</h5>
        <p class="text-muted small mb-0">{{ __('messages.grading_sub') }}</p>
    </div>

    <div class="card">
        <div class="card-body p-4">
            <div class="row g-4">
                <div class="col-md-4">
                    <span class="badge badge-soft-success mb-2">{{ __('messages.grade_short_A') }}</span>
                    <p class="small text-muted mb-0">{{ __('messages.grade_A_desc') }}</p>
                </div>
                <div class="col-md-4">
                    <span class="badge badge-soft-info mb-2">{{ __('messages.grade_short_B') }}</span>
                    <p class="small text-muted mb-0">{{ __('messages.grade_B_desc') }}</p>
                </div>
                <div class="col-md-4">
                    <span class="badge badge-soft-warning mb-2">{{ __('messages.grade_short_C') }}</span>
                    <p class="small text-muted mb-0">{{ __('messages.grade_C_desc') }}</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 6. Understated Bottom CTA --}}
<section class="landing-cta p-4 text-center mb-2">
    <h5 class="fw-bold text-dark mb-1">{{ __('messages.cta_title') }}</h5>
    <p class="text-muted small mb-3 mx-auto" style="max-width: 480px;">{{ __('messages.cta_subtitle') }}</p>
    <div class="d-flex justify-content-center flex-wrap gap-2">
        @auth
            @if(auth()->user()->isMember())
                <a href="{{ route('seller.products.create') }}" class="btn btn-success px-3">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.sell_item') }}
                </a>
            @endif
        @else
            <a href="{{ route('register') }}" class="btn btn-success px-3">
                {{ __('messages.register') }}
            </a>
        @endauth
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-dark px-3">
            {{ __('messages.explore_catalog') }}
        </a>
    </div>
</section>
@endsection
