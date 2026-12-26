@extends('layouts.app')

@section('title', __('messages.catalog'))

@section('content')
<div class="hero-banner p-4 p-md-5 mb-4 shadow-sm">
    <div class="row align-items-center g-3">
        <div class="col-lg-8">
            <span class="badge bg-white text-success rounded-pill px-3 py-2 mb-2 fw-semibold">
                <i class="bi bi-patch-check-fill me-1"></i>{{ __('messages.curated_verified') }} · Grade A / B / C
            </span>
            <h2 class="fw-bold mb-2">{{ __('messages.hero_title') }}</h2>
            <p class="mb-0 opacity-75">{{ __('messages.hero_subtitle') }}</p>
        </div>
        <div class="col-lg-4 text-lg-end">
            @auth
                @if(auth()->user()->isMember())
                    <a href="{{ route('seller.products.create') }}" class="btn btn-light text-success fw-bold rounded-pill px-4 py-2 shadow-sm">
                        <i class="bi bi-plus-circle-fill me-1"></i>{{ __('messages.sell_item') }}
                    </a>
                @endif
            @else
                <a href="{{ route('register') }}" class="btn btn-light text-success fw-bold rounded-pill px-4 py-2 shadow-sm">
                    <i class="bi bi-person-plus-fill me-1"></i>{{ __('messages.register') }}
                </a>
            @endauth
        </div>
    </div>

    <form action="{{ route('catalog.index') }}" method="GET" class="row g-2 mt-4">
        <div class="col-md-5">
            <div class="input-group">
                <span class="input-group-text bg-white border-0 text-muted"><i class="bi bi-search"></i></span>
                <input type="text" name="search" value="{{ request('search') }}" class="form-control"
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
            <button type="submit" class="btn btn-warning fw-semibold w-100">
                <i class="bi bi-funnel-fill me-1"></i>{{ __('messages.filter') }}
            </button>
            @if(request()->hasAny(['search', 'category', 'grade']))
                <a href="{{ route('catalog.index') }}" class="btn btn-outline-light" title="{{ __('messages.reset') }}">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>
</div>

{{-- Quick Category Filter Pills --}}
<div class="d-flex flex-wrap gap-2 mb-4">
    <a href="{{ route('catalog.index', array_filter(['search' => request('search'), 'grade' => request('grade')])) }}"
       class="btn btn-sm rounded-pill px-3 category-pill {{ ! request('category') ? 'active' : '' }}">
        {{ __('messages.all_categories') }}
    </a>
    @foreach($categories as $category)
        <a href="{{ route('catalog.index', array_filter(['category' => $category->id, 'search' => request('search'), 'grade' => request('grade')])) }}"
           class="btn btn-sm rounded-pill px-3 category-pill {{ request('category') == $category->id ? 'active' : '' }}">
            {{ $category->localized_name }}
        </a>
    @endforeach
</div>

<div class="row g-3">
    @forelse($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card shadow-sm h-100">
                <a href="{{ route('products.show', $product) }}" class="text-decoration-none">
                    <div class="product-img-wrap">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" loading="lazy">
                        <span class="badge {{ $product->gradeBadgeClass() }} position-absolute top-0 start-0 m-2 shadow-sm">
                            {{ __('messages.grade_short_' . $product->condition_grade) }}
                        </span>
                        @if(($product->images_count ?? 0) > 1)
                            <span class="badge badge-overlay-dark position-absolute top-0 end-0 m-2">
                                <i class="bi bi-images me-1"></i>{{ $product->images_count }}
                            </span>
                        @endif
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
    @empty
        <div class="col-12">
            <div class="card shadow-sm text-center py-5">
                <div class="card-body">
                    <i class="bi bi-bag-x fs-1 text-muted d-block mb-2"></i>
                    <p class="text-muted mb-3">{{ __('messages.no_products') }}</p>
                    @if(request()->hasAny(['search', 'category', 'grade']))
                        <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-success rounded-pill px-4">{{ __('messages.reset') }}</a>
                    @endif
                </div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
