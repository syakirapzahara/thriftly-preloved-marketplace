@extends('layouts.app')

@section('title', __('messages.catalog'))

@section('content')
{{-- Clean Editorial Catalog Header & Filter Bar (No Gradient Banner / No Loud Yellow Button) --}}
<div class="catalog-header-panel p-4 mb-4">
    <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-3">
        <div>
            <h4 class="fw-bold mb-1">{{ __('messages.hero_title') }}</h4>
            <p class="text-muted small mb-0">{{ __('messages.hero_subtitle') }}</p>
        </div>
        @auth
            @if(auth()->user()->isMember())
                <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-success px-3">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.sell_item') }}
                </a>
            @endif
        @else
            <a href="{{ route('register') }}" class="btn btn-sm btn-outline-dark px-3">
                {{ __('messages.start_selling') }}
            </a>
        @endauth
    </div>

    <form action="{{ route('catalog.index') }}" method="GET" class="row g-2">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control border-start-0"
                       placeholder="{{ __('messages.search_placeholder') }}">
            </div>
        </div>
        <div class="col-6 col-md-3">
            <select name="category" class="form-select">
                <option value="">{{ __('messages.all_categories') }}</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->localized_name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-6 col-md-2">
            <select name="grade" class="form-select">
                <option value="">{{ __('messages.all_grades') }}</option>
                <option value="A" {{ request('grade') === 'A' ? 'selected' : '' }}>{{ __('messages.grade_short_A') }}</option>
                <option value="B" {{ request('grade') === 'B' ? 'selected' : '' }}>{{ __('messages.grade_short_B') }}</option>
                <option value="C" {{ request('grade') === 'C' ? 'selected' : '' }}>{{ __('messages.grade_short_C') }}</option>
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-success w-100">
                {{ __('messages.filter') }}
            </button>
            @if(request()->hasAny(['search', 'category', 'grade']))
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-secondary" title="{{ __('messages.reset') }}">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Quick Category Filter Strip --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('catalog.index', array_filter(['search' => request('search'), 'grade' => request('grade')])) }}"
       class="btn btn-sm category-pill {{ ! request('category') ? 'active' : '' }}">
        {{ __('messages.all_categories') }}
    </a>
    @foreach($categories as $category)
        <a href="{{ route('catalog.index', array_filter(['category' => $category->id, 'search' => request('search'), 'grade' => request('grade')])) }}"
           class="btn btn-sm category-pill {{ request('category') == $category->id ? 'active' : '' }}">
            {{ $category->localized_name }}
        </a>
    @endforeach
</div>

{{-- Product Grid --}}
<div class="row g-3">
    @forelse($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                <div class="product-img-wrap">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
                    <span class="badge badge-overlay-light position-absolute top-0 start-0 m-2">
                        {{ __('messages.grade_short_' . $product->condition_grade) }}
                    </span>
                    @if(($product->images_count ?? 0) > 1)
                        <span class="badge badge-overlay-dark position-absolute bottom-0 end-0 m-2" style="font-size: 0.7rem;">
                            <i class="bi bi-images me-1"></i>{{ $product->images_count }}
                        </span>
                    @endif
                </div>

                <div class="card-body d-flex flex-column p-3">
                    <div class="text-muted mb-1 text-truncate" style="font-size: 0.78rem;">
                        {{ $product->brand }} &middot; {{ $product->size }}
                    </div>
                    <a href="{{ route('products.show', $product) }}" class="stretched-link text-decoration-none text-dark fw-semibold mb-1 text-truncate" title="{{ $product->title }}">
                        {{ $product->title }}
                    </a>
                    <div class="text-muted mb-3 text-truncate" style="font-size: 0.76rem;">
                        {{ $product->category->localized_name }}
                    </div>

                    <div class="mt-auto pt-2 border-top d-flex justify-content-between align-items-center gap-2">
                        <span class="fw-bold text-success">{{ $product->formattedPrice() }}</span>
                        <span class="text-muted text-truncate" style="font-size: 0.76rem;">{{ '@' . $product->seller->name }}</span>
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
