@extends('layouts.app')

@section('title', __('messages.dashboard') . ' — Admin')

@section('content')
{{-- Clean Admin Header --}}
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <span class="eyebrow"><i class="bi bi-shield-check me-1"></i>{{ __('messages.role_admin') }}</span>
        <h1 class="page-title mb-0">{{ '@' . auth()->user()->name }}</h1>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary px-3">
            <i class="bi bi-star me-1"></i>{{ __('messages.reviews_moderation') }} ({{ $stats['total_reviews'] }})
        </a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success px-3">
            <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_category') }}
        </a>
    </div>
</div>

{{-- 4 Uniform Single-Row KPI Cards (Vertical Layout — Zero Overflow / Zero Wrapping) --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.curation.index', ['status' => 'pending']) }}" class="card stat-card h-100 text-decoration-none text-dark">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-icon"><i class="bi bi-patch-check"></i></span>
                    <i class="bi bi-arrow-up-right text-muted small"></i>
                </div>
                <div class="fs-3 fw-bold lh-1 mb-1">{{ $stats['pending_curation'] }}</div>
                <div class="fw-semibold small text-dark text-truncate">{{ __('messages.pending_curation') }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('messages.admin_stat_review_needed') }}</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.orders.index') }}" class="card stat-card h-100 text-decoration-none text-dark">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-icon"><i class="bi bi-receipt"></i></span>
                    <i class="bi bi-arrow-up-right text-muted small"></i>
                </div>
                <div class="fs-3 fw-bold lh-1 mb-1">{{ $stats['total_orders'] }}</div>
                <div class="fw-semibold small text-dark text-truncate">{{ __('messages.total_orders') }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('messages.admin_stat_ongoing', ['count' => $stats['active_orders']]) }}</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.curation.index', ['status' => 'approved']) }}" class="card stat-card h-100 text-decoration-none text-dark">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-icon"><i class="bi bi-box-seam"></i></span>
                    <i class="bi bi-arrow-up-right text-muted small"></i>
                </div>
                <div class="fs-3 fw-bold lh-1 mb-1">{{ $stats['total_products'] }}</div>
                <div class="fw-semibold small text-dark text-truncate">{{ __('messages.total_products') }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('messages.admin_stat_in_catalog', ['count' => $stats['approved_products']]) }}</div>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.categories.index') }}" class="card stat-card h-100 text-decoration-none text-dark">
            <div class="card-body p-3">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <span class="stat-icon"><i class="bi bi-tags"></i></span>
                    <i class="bi bi-arrow-up-right text-muted small"></i>
                </div>
                <div class="fs-3 fw-bold lh-1 mb-1">{{ $stats['total_categories'] }}</div>
                <div class="fw-semibold small text-dark text-truncate">{{ __('messages.total_categories') }}</div>
                <div class="text-muted text-truncate" style="font-size: 0.72rem;">{{ __('messages.admin_stat_bilingual') }}</div>
            </div>
        </a>
    </div>
</div>

{{-- Two-Column Activity Queues --}}
<div class="row g-4">
    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong class="small text-uppercase text-muted" style="letter-spacing: 0.04em;">
                    <i class="bi bi-patch-check text-success me-1"></i>{{ __('messages.pending_curation') }}
                </strong>
                <a href="{{ route('admin.curation.index') }}" class="text-link">{{ __('messages.view_detail') }} &rarr;</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentPendingProducts as $p)
                    <div class="list-group-item py-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <img src="{{ $p->imageUrl() }}" alt="{{ $p->title }}" style="width: 42px; height: 42px; object-fit: cover;" class="rounded border flex-shrink-0">
                            <div class="overflow-hidden">
                                <a href="{{ route('products.show', $p) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate small">{{ $p->title }}</a>
                                <div class="small text-muted">
                                    {{ '@' . $p->seller->name }} &middot;
                                    <span class="badge {{ $p->gradeBadgeClass() }}">{{ __('messages.grade_short_' . $p->condition_grade) }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="flex-shrink-0 d-flex gap-1">
                            <form action="{{ route('admin.curation.approve', $p) }}" method="POST"
                                  data-confirm="true"
                                  data-confirm-title="{{ __('messages.approve') }} {{ __('messages.product') }}"
                                  data-confirm-message="{{ __('messages.confirm_approve_curation') }}"
                                  data-confirm-btn="{{ __('messages.approve') }}"
                                  data-confirm-variant="success">
                                @csrf
                                <button type="submit" class="btn btn-sm btn-success px-2" title="{{ __('messages.approve') }}">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <a href="{{ route('admin.curation.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-secondary px-2" title="{{ __('messages.view_detail') }}">
                                <i class="bi bi-sliders"></i>
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong class="small text-uppercase text-muted" style="letter-spacing: 0.04em;">
                    <i class="bi bi-receipt text-success me-1"></i>{{ __('messages.orders_monitor') }}
                </strong>
                <a href="{{ route('admin.orders.index') }}" class="text-link">{{ __('messages.view_detail') }} &rarr;</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentOrders as $o)
                    <a href="{{ route('admin.orders.index', ['status' => $o->status]) }}" class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="overflow-hidden">
                            <div class="fw-semibold text-dark text-truncate small">{{ $o->product->title }}</div>
                            <div class="small text-muted">
                                <code>{{ $o->order_code }}</code> &middot; {{ '@' . $o->seller->name }} &rarr; {{ '@' . $o->buyer->name }}
                            </div>
                        </div>
                        <div class="flex-shrink-0 d-flex align-items-center gap-2">
                            <span class="badge {{ $o->statusBadgeClass() }}">{{ __('messages.order_status_' . $o->status) }}</span>
                            <i class="bi bi-chevron-right text-muted small"></i>
                        </div>
                    </a>
                @empty
                    <div class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
