@extends('layouts.app')

@section('title', __('messages.catalog'))

@section('content')
{{-- Editorial Page Header Directly on Warm Paper (No Boxed Card, No Competing Green CTA) --}}
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <span class="eyebrow"><i class="bi bi-patch-check me-1"></i>{{ __('messages.landing_eyebrow') }}</span>
        <h1 class="page-title mb-1">{{ __('messages.hero_title') }}</h1>
        <p class="text-muted small mb-0">{{ __('messages.hero_subtitle') }}</p>
    </div>
    <div class="small text-muted">
        <i class="bi bi-box-seam me-1"></i>{{ __('messages.items_available', ['count' => $products->total()]) }}
    </div>
</div>

{{-- Quiet Single-Surface Filter Toolbar (Dark Filter Button — Navbar "+ Jual" Stays Sole Green CTA) --}}
<form action="{{ route('catalog.index') }}" method="GET" class="filter-toolbar mb-3">
    <div class="row g-2 align-items-center">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text border-0"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control border-0"
                       placeholder="{{ __('messages.search_placeholder') }}">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <select name="category" class="form-select border-0">
                <option value="">{{ __('messages.all_categories') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->localized_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="grade" class="form-select border-0">
                <option value="">{{ __('messages.all_grades') }}</option>
                <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>{{ __('messages.grade_short_A') }}</option>
                <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>{{ __('messages.grade_short_B') }}</option>
                <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>{{ __('messages.grade_short_C') }}</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dark w-100">
                <i class="bi bi-sliders me-1"></i>{{ __('messages.filter') }}
            </button>
            @if(request()->hasAny(['search', 'category', 'grade']))
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary" title="{{ __('messages.reset') }}">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </div>
</form>

{{-- Ghost Category Chips (Only Active Chip is Raised) --}}
<div class="d-flex flex-wrap gap-1 mb-4">
    <a href="{{ route('catalog.index', array_filter(['search' => request('search'), 'grade' => request('grade')])) }}"
       class="btn btn-sm category-pill {{ ! request('category') ? 'active' : '' }}">
        <i class="bi bi-grid-3x3-gap me-1"></i>{{ __('messages.all_categories') }}
    </a>
    @foreach($categories as $category)
        <a href="{{ route('catalog.index', array_filter(['category' => $category->id, 'search' => request('search'), 'grade' => request('grade')])) }}"
           class="btn btn-sm category-pill {{ request('category') == $category->id ? 'active' : '' }}">
            {{ $category->localized_name }}
        </a>
    @endforeach
</div>

{{-- Photo-First Product Grid Sitting Directly on Warm Kraft Paper --}}
<div class="row g-4">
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
                    <div class="product-meta text-truncate mb-1">
                        {{ $product->brand }} &middot; {{ $product->size }}
                    </div>
                    <a href="{{ route('products.show', $product) }}" class="product-title stretched-link text-truncate mb-2" title="{{ $product->title }}">
                        {{ $product->title }}
                    </a>
                    <div class="mt-auto d-flex justify-content-between align-items-baseline gap-2">
                        <span class="product-price">{{ $product->formattedPrice() }}</span>
                        <span class="product-meta text-truncate">{{ '@' . $product->seller->name }}</span>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="card text-center py-5">
                <div class="card-body">
                    <i class="bi bi-bag text-muted fs-2 d-block mb-2"></i>
                    <p class="text-muted small mb-3">{{ __('messages.no_products') }}</p>
                    @if(request()->hasAny(['search', 'category', 'grade']))
                        <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-secondary px-3">{{ __('messages.reset') }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
