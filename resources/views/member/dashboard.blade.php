@extends('layouts.app')

@section('title', '@' . auth()->user()->name . ' — ' . __('messages.dashboard'))

@section('content')
{{-- Clean Profile Cover Card (No Redundant +Sell Button) --}}
<div class="card mb-3 overflow-hidden">
    <div class="profile-banner-wrap">
        <img src="{{ auth()->user()->bannerUrl() }}" alt="Header banner">
    </div>

    <div class="card-body px-3 px-md-4 pt-0 pb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
            <div class="d-flex align-items-end gap-3">
                <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="profile-avatar-lg">
                <div class="pb-1">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h4 class="fw-bold mb-0">{{ '@' . auth()->user()->name }}</h4>
                        <span class="badge badge-soft-success">{{ __('messages.role_member') }}</span>
                    </div>
                    <div class="small text-muted mt-1">
                        @if($profileStats['avg_rating'])
                            <i class="bi bi-star-fill text-warning me-1"></i><strong class="text-dark">{{ $profileStats['avg_rating'] }}</strong> ({{ $profileStats['reviews_count'] }})
                        @else
                            {{ __('messages.seller_no_rating') }}
                        @endif
                        &middot; {{ __('messages.seller_sold_count', ['count' => $profileStats['sold_count']]) }}
                        &middot; {{ __('messages.joined_since', ['date' => auth()->user()->created_at->format('M Y')]) }}
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2 pb-1">
                <a href="{{ route('users.show', auth()->user()->name) }}" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-person me-1"></i>{{ __('messages.view_profile') }}
                </a>
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-sliders me-1"></i>{{ __('messages.edit_profile') }}
                </a>
            </div>
        </div>

        @if(auth()->user()->bio)
            <p class="small text-secondary mb-2">{{ auth()->user()->bio }}</p>
        @endif

        {{-- 4 Clickable KPI Tiles --}}
        <div class="row g-2 border-top pt-2">
            <div class="col-6 col-md-3">
                <a href="{{ route('seller.products.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-box-seam"></i><span>{{ __('messages.my_products') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['my_products'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.72rem;">({{ $stats['approved_products'] }} {{ __('messages.stat_active_suffix') }})</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('seller.offers.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-tag"></i><span>{{ __('messages.incoming_offers') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['incoming_offers'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.72rem;">{{ __('messages.stat_pending_suffix') }}</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('buyer.orders.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-receipt"></i><span>{{ __('messages.my_orders') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['my_orders'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.72rem;">({{ $stats['incoming_orders'] }} {{ __('messages.stat_selling_suffix') }})</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('chat.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-chat-dots"></i><span>{{ __('messages.chat_inbox') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['unread_messages'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.72rem;">{{ __('messages.stat_unread_suffix') }}</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Streamlined Quick-Access Management Bar (Replaces Redundant 9-Item Sidebar) --}}
<div class="hub-pill-nav mb-4">
    <a href="{{ route('seller.products.index') }}" class="hub-pill">
        <i class="bi bi-box-seam text-success"></i>{{ __('messages.my_products') }}
        <span class="badge badge-soft-neutral">{{ $stats['my_products'] }}</span>
    </a>
    <a href="{{ route('seller.offers.index') }}" class="hub-pill">
        <i class="bi bi-tag text-success"></i>{{ __('messages.incoming_offers') }}
        @if($stats['incoming_offers'] > 0)
            <span class="badge badge-soft-warning">{{ $stats['incoming_offers'] }}</span>
        @endif
    </a>
    <a href="{{ route('seller.orders.index') }}" class="hub-pill">
        <i class="bi bi-bag-check text-success"></i>{{ __('messages.incoming_orders') }}
        @if($stats['pending_sales'] > 0)
            <span class="badge badge-soft-success">{{ $stats['pending_sales'] }}</span>
        @endif
    </a>
    <a href="{{ route('buyer.orders.index') }}" class="hub-pill">
        <i class="bi bi-receipt text-muted"></i>{{ __('messages.my_orders') }}
    </a>
    <a href="{{ route('buyer.offers.index') }}" class="hub-pill">
        <i class="bi bi-cash-coin text-muted"></i>{{ __('messages.my_offers') }}
    </a>
    <a href="{{ route('buyer.addresses.index') }}" class="hub-pill">
        <i class="bi bi-geo-alt text-muted"></i>{{ __('messages.my_addresses') }}
    </a>
    <a href="{{ route('buyer.reviews.index') }}" class="hub-pill">
        <i class="bi bi-star text-muted"></i>{{ __('messages.my_reviews') }}
    </a>
</div>

{{-- Clean Unified 2-Tab Activity Workspace --}}
<div class="card">
    <div class="card-header bg-white px-4 pt-3 pb-0 border-0">
        <ul class="nav nav-underline-clean" id="memberActivityTab" role="tablist">
            <li class="nav-item" role="presentation">
                <button class="nav-link active" id="sell-tab" data-bs-toggle="tab" data-bs-target="#sell-pane" type="button" role="tab">
                    <i class="bi bi-shop me-1"></i>{{ __('messages.selling_activity') }}
                    @if($stats['incoming_offers'] + $stats['pending_sales'] > 0)
                        <span class="badge badge-soft-warning ms-1">{{ $stats['incoming_offers'] + $stats['pending_sales'] }}</span>
                    @endif
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy-pane" type="button" role="tab">
                    <i class="bi bi-bag me-1"></i>{{ __('messages.buying_activity') }}
                    @if($stats['active_my_orders'] > 0)
                        <span class="badge badge-soft-neutral ms-1">{{ $stats['active_my_orders'] }}</span>
                    @endif
                </button>
            </li>
        </ul>
    </div>

    <div class="card-body p-4">
        <div class="tab-content" id="memberActivityContent">
            {{-- Selling Pane --}}
            <div class="tab-pane fade show active" id="sell-pane" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="spec-label mb-0">{{ __('messages.incoming_offers') }}</span>
                            <a href="{{ route('seller.offers.index') }}" class="text-link">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded">
                            @forelse($recentIncomingOffers as $offer)
                                <div class="list-group-item py-2 px-3 d-flex justify-content-between align-items-center gap-2">
                                    <div class="overflow-hidden">
                                        <a href="{{ route('products.show', $offer->product) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate small">
                                            {{ $offer->product->title }}
                                        </a>
                                        <div class="small text-muted">
                                            <a href="{{ route('users.show', $offer->buyer->name) }}" class="text-muted text-decoration-none">{{ '@' . $offer->buyer->name }}</a>
                                            &middot; <strong class="text-success">{{ $offer->formattedPrice() }}</strong>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 d-flex align-items-center gap-1">
                                        @if($offer->status === 'pending' && $offer->product->status === 'approved')
                                            <form action="{{ route('seller.offers.accept', $offer) }}" method="POST"
                                                  data-confirm="true"
                                                  data-confirm-title="{{ __('messages.accept_offer') }}"
                                                  data-confirm-message="{{ __('messages.confirm_accept_offer') }}"
                                                  data-confirm-btn="{{ __('messages.accept_offer') }}"
                                                  data-confirm-variant="success">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success px-2" title="{{ __('messages.accept_offer') }}">
                                                    <i class="bi bi-check-lg"></i>
                                                </button>
                                            </form>
                                            <form action="{{ route('seller.offers.reject', $offer) }}" method="POST"
                                                  data-confirm="true"
                                                  data-confirm-title="{{ __('messages.reject_offer') }}"
                                                  data-confirm-message="{{ __('messages.confirm_reject_offer') }}"
                                                  data-confirm-btn="{{ __('messages.reject_offer') }}"
                                                  data-confirm-variant="danger">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-outline-danger px-2" title="{{ __('messages.reject_offer') }}">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="spec-label mb-0">{{ __('messages.incoming_orders') }}</span>
                            <a href="{{ route('seller.orders.index') }}" class="text-link">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded">
                            @forelse($recentSales as $order)
                                <div class="list-group-item py-2 px-3 d-flex justify-content-between align-items-center gap-2">
                                    <a href="{{ route('seller.orders.show', $order) }}" class="overflow-hidden text-decoration-none text-dark flex-grow-1">
                                        <div class="fw-semibold text-truncate small">{{ $order->product->title }}</div>
                                        <div class="small text-muted">
                                            <code>{{ $order->order_code }}</code> &middot; {{ '@' . $order->buyer->name }} &middot; <strong class="text-success">{{ $order->formattedPrice() }}</strong>
                                        </div>
                                    </a>
                                    <div class="flex-shrink-0 d-flex align-items-center gap-1">
                                        <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
                                        <a href="{{ route('chat.show', ['product' => $order->product_id, 'user' => $order->buyer_id]) }}"
                                           class="btn btn-sm btn-outline-secondary px-2" title="{{ __('messages.open_inapp_chat') }}">
                                            <i class="bi bi-chat-dots"></i>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            {{-- Buying Pane --}}
            <div class="tab-pane fade" id="buy-pane" role="tabpanel">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="spec-label mb-0">{{ __('messages.my_orders') }}</span>
                            <a href="{{ route('buyer.orders.index') }}" class="text-link">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded">
                            @forelse($recentOrders as $order)
                                <a href="{{ route('buyer.orders.show', $order) }}" class="list-group-item list-group-item-action py-2 px-3 d-flex justify-content-between align-items-center gap-2">
                                    <div class="overflow-hidden">
                                        <div class="fw-semibold text-dark text-truncate small">{{ $order->product->title }}</div>
                                        <div class="small text-muted">
                                            <code>{{ $order->order_code }}</code> &middot; {{ '@' . $order->seller->name }} &middot; <strong class="text-success">{{ $order->formattedPrice() }}</strong>
                                        </div>
                                    </div>
                                    <div class="flex-shrink-0 d-flex align-items-center gap-2">
                                        <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
                                        <i class="bi bi-chevron-right text-muted small"></i>
                                    </div>
                                </a>
                            @empty
                                <div class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>
                    </div>

                    <div class="col-lg-6">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="spec-label mb-0">{{ __('messages.my_offers') }}</span>
                            <a href="{{ route('buyer.offers.index') }}" class="text-link">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded">
                            @forelse($recentMyOffers as $offer)
                                <div class="list-group-item py-2 px-3 d-flex justify-content-between align-items-center gap-2">
                                    <div class="overflow-hidden">
                                        <a href="{{ route('products.show', $offer->product) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate small">
                                            {{ $offer->product->title }}
                                        </a>
                                        <div class="small text-success fw-semibold">{{ $offer->formattedPrice() }}</div>
                                    </div>
                                    <div class="flex-shrink-0">
                                        @if($offer->status === 'accepted' && ! $offer->order && $offer->product->status === 'approved')
                                            <a href="{{ route('buyer.checkout.show', ['product' => $offer->product_id, 'offer_id' => $offer->id]) }}" class="btn btn-sm btn-success">
                                                {{ __('messages.buy_now') }}
                                            </a>
                                        @else
                                            <span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
