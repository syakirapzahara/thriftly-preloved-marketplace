@extends('layouts.app')

@section('title', __('messages.dashboard') . ' — Admin')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="stat-icon rounded-circle"><i class="bi bi-shield-check"></i></div>
        <div>
            <h4 class="fw-bold mb-0">{{ '@' . auth()->user()->name }}</h4>
            <small class="text-muted">{{ __('messages.role_admin') }} · Thriftly Moderation</small>
        </div>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('admin.reviews.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
            <i class="bi bi-star me-1"></i>{{ __('messages.reviews_moderation') }} ({{ $stats['total_reviews'] }})
        </a>
        <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
            <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_category') }}
        </a>
    </div>
</div>

{{-- 4 Clickable Minimalist Stat Cards --}}
<div class="row g-3 mb-4">
    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.curation.index', ['status' => 'pending']) }}" class="card stat-card shadow-sm h-100 text-decoration-none text-dark">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-patch-check"></i></div>
                    <div>
                        <div class="text-muted small">{{ __('messages.pending_curation') }}</div>
                        <div class="fs-4 fw-bold lh-1 my-1">{{ $stats['pending_curation'] }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.admin_stat_review_needed') }}</div>
                    </div>
                </div>
                <i class="bi bi-chevron-right stat-arrow"></i>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.orders.index') }}" class="card stat-card shadow-sm h-100 text-decoration-none text-dark">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-receipt"></i></div>
                    <div>
                        <div class="text-muted small">{{ __('messages.total_orders') }}</div>
                        <div class="fs-4 fw-bold lh-1 my-1">{{ $stats['total_orders'] }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.admin_stat_ongoing', ['count' => $stats['active_orders']]) }}</div>
                    </div>
                </div>
                <i class="bi bi-chevron-right stat-arrow"></i>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.curation.index', ['status' => 'approved']) }}" class="card stat-card shadow-sm h-100 text-decoration-none text-dark">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-box-seam"></i></div>
                    <div>
                        <div class="text-muted small">{{ __('messages.total_products') }}</div>
                        <div class="fs-4 fw-bold lh-1 my-1">{{ $stats['total_products'] }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.admin_stat_in_catalog', ['count' => $stats['approved_products']]) }}</div>
                    </div>
                </div>
                <i class="bi bi-chevron-right stat-arrow"></i>
            </div>
        </a>
    </div>

    <div class="col-6 col-lg-3">
        <a href="{{ route('admin.categories.index') }}" class="card stat-card shadow-sm h-100 text-decoration-none text-dark">
            <div class="card-body d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-icon"><i class="bi bi-tags"></i></div>
                    <div>
                        <div class="text-muted small">{{ __('messages.total_categories') }}</div>
                        <div class="fs-4 fw-bold lh-1 my-1">{{ $stats['total_categories'] }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.admin_stat_bilingual') }}</div>
                    </div>
                </div>
                <i class="bi bi-chevron-right stat-arrow"></i>
            </div>
        </a>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong><i class="bi bi-patch-check text-success me-2"></i>{{ __('messages.pending_curation') }}</strong>
                <a href="{{ route('admin.curation.index') }}" class="btn btn-sm btn-outline-success rounded-pill">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentPendingProducts as $p)
                    <div class="list-group-item py-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2 overflow-hidden">
                            <img src="{{ $p->imageUrl() }}" alt="{{ $p->title }}" style="width: 44px; height: 44px; object-fit: cover;" class="rounded border flex-shrink-0">
                            <div class="overflow-hidden">
                                <a href="{{ route('products.show', $p) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate">{{ $p->title }}</a>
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
                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3" title="{{ __('messages.approve') }}">
                                    <i class="bi bi-check-lg"></i>
                                </button>
                            </form>
                            <a href="{{ route('admin.curation.index', ['status' => 'pending']) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2">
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
        <div class="card shadow-sm h-100">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong><i class="bi bi-receipt text-success me-2"></i>{{ __('messages.orders_monitor') }}</strong>
                <a href="{{ route('admin.orders.index') }}" class="btn btn-sm btn-outline-success rounded-pill">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="list-group list-group-flush">
                @forelse($recentOrders as $o)
                    <a href="{{ route('admin.orders.index', ['status' => $o->status]) }}" class="list-group-item list-group-item-action py-3 d-flex justify-content-between align-items-center gap-2">
                        <div class="overflow-hidden">
                            <div class="fw-semibold text-dark text-truncate">{{ $o->product->title }}</div>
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
