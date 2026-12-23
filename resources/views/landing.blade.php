@extends('layouts.app')

@section('title', 'Thriftly — ' . __('messages.app_tagline'))

@section('content')
{{-- 1. Minimalist Editorial Hero --}}
<section class="landing-hero p-4 p-lg-5 mb-5 shadow-sm">
    <div class="row align-items-center g-4 g-lg-5">
        <div class="col-lg-6">
            <span class="badge badge-soft-success rounded-pill px-3 py-2 mb-3">
                <i class="bi bi-patch-check-fill me-1"></i>{{ __('messages.curated_verified') }} &middot; Grade A / B / C
            </span>

            <h1 class="display-6 fw-bold text-dark lh-sm mb-3">
                {{ __('messages.landing_headline') }}
            </h1>

            <p class="text-muted mb-4">
                {{ __('messages.landing_subheadline') }}
            </p>

            {{-- Quick Search Bar -> Catalog --}}
            <form action="{{ route('catalog.index') }}" method="GET" class="mb-4">
                <div class="input-group input-group-lg shadow-sm rounded-pill overflow-hidden border">
                    <span class="input-group-text bg-white border-0 text-muted ps-3"><i class="bi bi-search"></i></span>
                    <input type="text" name="search" class="form-control border-0 fs-6"
                           placeholder="{{ __('messages.search_placeholder') }}">
                    <button type="submit" class="btn btn-success px-4 fs-6 fw-semibold">
                        {{ __('messages.filter') }}
                    </button>
                </div>
            </form>

            <div class="d-flex flex-wrap gap-2 mb-4">
                <a href="{{ route('catalog.index') }}" class="btn btn-success rounded-pill px-4 py-2 fw-semibold">
                    <i class="bi bi-grid me-1"></i>{{ __('messages.explore_catalog') }}
                </a>
                @auth
                    @if(auth()->user()->isMember())
                        <a href="{{ route('seller.products.create') }}" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
                            <i class="bi bi-plus-lg me-1"></i>{{ __('messages.start_selling') }}
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">
                        <i class="bi bi-plus-lg me-1"></i>{{ __('messages.start_selling') }}
                    </a>
                @endauth
            </div>

            <div class="d-flex flex-wrap gap-4 pt-3 border-top small">
                <div>
                    <div class="fw-bold fs-5 text-dark lh-1">{{ $stats['curated_products'] }}+</div>
                    <div class="text-muted mt-1">{{ __('messages.curated_items_stat') }}</div>
                </div>
                <div>
                    <div class="fw-bold fs-5 text-dark lh-1">{{ $stats['active_members'] }}+</div>
                    <div class="text-muted mt-1">{{ __('messages.trusted_members_stat') }}</div>
                </div>
                <div>
                    <div class="fw-bold fs-5 text-success lh-1">Rp 0</div>
                    <div class="text-muted mt-1">{{ __('messages.free_platform_stat') }}</div>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="row g-3">
                @foreach($featuredProducts->take(4) as $item)
                    <div class="col-6">
                        <a href="{{ route('products.show', $item) }}" class="bento-tile shadow-sm text-decoration-none">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->title }}">
                            <span class="badge {{ $item->gradeBadgeClass() }} position-absolute top-0 start-0 m-2">
                                {{ __('messages.grade_short_' . $item->condition_grade) }}
                            </span>
                            <span class="badge badge-overlay-dark position-absolute bottom-0 start-0 m-2 fw-semibold">
                                {{ $item->formattedPrice() }}
                            </span>
                        </a>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- 2. Browse by Category --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <div>
            <h4 class="fw-bold mb-1">{{ __('messages.browse_categories') }}</h4>
        </div>
        <a href="{{ route('catalog.index') }}" class="small text-success text-decoration-none fw-semibold">
            {{ __('messages.view_all_catalog') }} &rarr;
        </a>
    </div>

    <div class="row g-3">
        @foreach($categories as $category)
            <div class="col-6 col-md-4 col-lg">
                <a href="{{ route('catalog.index', ['category' => $category->id]) }}" class="category-card d-block p-3 h-100">
                    <div class="fw-bold small mb-1">{{ $category->localized_name }}</div>
                    <div class="text-muted" style="font-size: 0.78rem;">
                        {{ __('messages.items_count', ['count' => $category->products_count]) }}
                    </div>
                </a>
            </div>
        @endforeach
    </div>
</section>

{{-- 3. Latest Curated Picks --}}
<section class="mb-5">
    <div class="d-flex justify-content-between align-items-end mb-3">
        <h4 class="fw-bold mb-0">{{ __('messages.latest_curated') }}</h4>
        <a href="{{ route('catalog.index') }}" class="small text-success text-decoration-none fw-semibold">
            {{ __('messages.view_all_catalog') }} &rarr;
        </a>
    </div>

    <div class="row g-3">
        @foreach($featuredProducts as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card product-card shadow-sm h-100">
                    <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                        <div class="product-img-wrap">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
                            <span class="badge {{ $product->gradeBadgeClass() }} position-absolute top-0 start-0 m-2 shadow-sm">
                                {{ __('messages.grade_short_' . $product->condition_grade) }}
                            </span>
                            <span class="badge badge-overlay-dark position-absolute bottom-0 end-0 m-2">
                                {{ $product->size }}
                            </span>
                        </div>
                    </a>
                    <div class="card-body d-flex flex-column p-3">
                        <div class="small text-muted mb-1">{{ $product->brand }} &middot; {{ $product->category->localized_name }}</div>
                        <a href="{{ route('products.show', $product) }}" class="text-decoration-none text-dark">
                            <h6 class="card-title fw-bold mb-2 text-truncate" title="{{ $product->title }}">{{ $product->title }}</h6>
                        </a>
                        <div class="d-flex align-items-center gap-2 mb-3">
                            <img src="{{ $product->seller->avatarUrl() }}" alt="{{ $product->seller->name }}" class="avatar-img">
                            <small class="text-muted text-truncate">{{ '@' . $product->seller->name }}</small>
                        </div>
                        <div class="mt-auto d-flex justify-content-between align-items-center pt-2 border-top">
                            <div class="fw-bold text-success">{{ $product->formattedPrice() }}</div>
                            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                                {{ __('messages.view_detail') }}
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</section>

{{-- 4. How Thriftly Works --}}
<section class="mb-5">
    <div class="mb-3">
        <h4 class="fw-bold mb-1">{{ __('messages.how_it_works') }}</h4>
        <p class="text-muted small mb-0">{{ __('messages.how_it_works_sub') }}</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="step-num">01</span>
                    <h6 class="fw-bold mb-0">{{ __('messages.step1_title') }}</h6>
                </div>
                <p class="small text-muted mb-0">{{ __('messages.step1_desc') }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="step-num">02</span>
                    <h6 class="fw-bold mb-0">{{ __('messages.step2_title') }}</h6>
                </div>
                <p class="small text-muted mb-0">{{ __('messages.step2_desc') }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-4">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <span class="step-num">03</span>
                    <h6 class="fw-bold mb-0">{{ __('messages.step3_title') }}</h6>
                </div>
                <p class="small text-muted mb-0">{{ __('messages.step3_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- 5. Transparent Condition Grading --}}
<section class="mb-5">
    <div class="mb-3">
        <h4 class="fw-bold mb-1">{{ __('messages.grading_title') }}</h4>
        <p class="text-muted small mb-0">{{ __('messages.grading_sub') }}</p>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-3">
                <div class="mb-2"><span class="badge bg-success">{{ __('messages.grade_short_A') }}</span></div>
                <p class="small text-muted mb-0">{{ __('messages.grade_A_desc') }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-3">
                <div class="mb-2"><span class="badge bg-primary">{{ __('messages.grade_short_B') }}</span></div>
                <p class="small text-muted mb-0">{{ __('messages.grade_B_desc') }}</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow-sm h-100 p-3">
                <div class="mb-2"><span class="badge bg-warning text-dark">{{ __('messages.grade_short_C') }}</span></div>
                <p class="small text-muted mb-0">{{ __('messages.grade_C_desc') }}</p>
            </div>
        </div>
    </div>
</section>

{{-- 6. Subtle Bottom CTA --}}
<section class="landing-cta p-4 p-md-5 text-center mb-2">
    <h4 class="fw-bold text-dark mb-2">{{ __('messages.cta_title') }}</h4>
    <p class="text-muted small mb-4 mx-auto" style="max-width: 540px;">{{ __('messages.cta_subtitle') }}</p>
    <div class="d-flex justify-content-center flex-wrap gap-2">
        @auth
            @if(auth()->user()->isMember())
                <a href="{{ route('seller.products.create') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.sell_item') }}
                </a>
            @endif
        @else
            <a href="{{ route('register') }}" class="btn btn-success rounded-pill px-4 fw-semibold">
                <i class="bi bi-person-plus me-1"></i>{{ __('messages.register') }}
            </a>
        @endauth
        <a href="{{ route('catalog.index') }}" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">
            {{ __('messages.explore_catalog') }}
        </a>
    </div>
</section>
@endsection
