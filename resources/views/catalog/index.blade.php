@extends('layouts.app')

@section('title', __('messages.catalog'))

@section('content')
<div class="bg-white border rounded p-4 mb-4">
    <h3 class="fw-bold mb-1">{{ __('messages.hero_title') }}</h3>
    <p class="text-muted mb-3">{{ __('messages.hero_subtitle') }}</p>

    <form action="{{ route('home') }}" method="GET" class="row g-2">
        <div class="col-md-5">
            <input type="text" name="search" value="{{ request('search') }}" class="form-control"
                   placeholder="{{ __('messages.search_placeholder') }}">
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
            <button type="submit" class="btn btn-success w-100">{{ __('messages.filter') }}</button>
            @if(request()->hasAny(['search', 'category', 'grade']))
                <a href="{{ route('home') }}" class="btn btn-outline-secondary">{{ __('messages.reset') }}</a>
            @endif
        </div>
    </form>
</div>

<div class="row g-3">
    @forelse($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="card product-card h-100">
                <div class="product-img-wrap">
                    @if($product->imageUrl())
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}">
                    @else
                        <div class="img-placeholder">{{ $product->brand }}</div>
                    @endif
                </div>
                <div class="card-body d-flex flex-column">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge {{ $product->gradeBadgeClass() }}">{{ __('messages.grade_short_' . $product->condition_grade) }}</span>
                        <small class="text-muted">{{ $product->size }}</small>
                    </div>
                    <h6 class="card-title mb-1 text-truncate" title="{{ $product->title }}">{{ $product->title }}</h6>
                    <div class="small text-muted mb-2">{{ $product->brand }} · {{ $product->category->localized_name }}</div>
                    <div class="mt-auto">
                        <div class="fw-bold text-success mb-2">{{ $product->formattedPrice() }}</div>
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-success w-100">
                            {{ __('messages.view_detail') }}
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center text-muted py-4">{{ __('messages.no_products') }}</div>
        </div>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
