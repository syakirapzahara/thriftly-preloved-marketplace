@extends('layouts.app')

@section('title', __('messages.my_products'))

@section('content')
<a href="{{ route('member.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.my_products') }}</h4>
    <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-success px-3">
        <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_product') }}
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.category') }}</th>
                    <th>{{ __('messages.grade') }}</th>
                    <th>{{ __('messages.price') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width: 44px; height: 44px; object-fit: cover;" class="rounded border flex-shrink-0">
                                <div>
                                    <a href="{{ route('products.show', $product) }}" class="fw-semibold text-dark text-decoration-none">{{ $product->title }}</a>
                                    <div class="small text-muted">{{ $product->brand }} &middot; {{ $product->size }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="small text-secondary">{{ $product->category->localized_name }}</td>
                        <td><span class="badge {{ $product->gradeBadgeClass() }}">{{ __('messages.grade_short_' . $product->condition_grade) }}</span></td>
                        <td class="fw-semibold text-success">{{ $product->formattedPrice() }}</td>
                        <td>
                            <span class="badge {{ $product->statusBadgeClass() }}">{{ __('messages.status_' . $product->status) }}</span>
                            @if($product->curation_note)
                                <div class="small text-muted mt-1" style="max-width: 220px;">{{ $product->curation_note }}</div>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            @if(! in_array($product->status, ['reserved', 'sold']))
                                <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-outline-secondary me-1">{{ __('messages.edit') }}</a>
                                <form action="{{ route('seller.products.destroy', $product) }}" method="POST" class="d-inline"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.delete') }} {{ __('messages.product') }}"
                                      data-confirm-message="{{ __('messages.confirm_delete_product') }}"
                                      data-confirm-btn="{{ __('messages.delete') }}"
                                      data-confirm-variant="danger"
                                      data-confirm-check="true">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button>
                                </form>
                            @else
                                <span class="text-muted small">&mdash;</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $products->links() }}</div>
@endsection
