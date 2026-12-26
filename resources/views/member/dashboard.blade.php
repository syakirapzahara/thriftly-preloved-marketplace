@extends('layouts.app')

@section('title', '@' . auth()->user()->name . ' — ' . __('messages.dashboard'))

@section('content')
{{-- Clean Profile Cover Card --}}
<div class="card shadow-sm mb-4 overflow-hidden">
    <div class="profile-banner-wrap">
        <img src="{{ auth()->user()->bannerUrl() }}" alt="Header banner">
    </div>

    <div class="card-body px-3 px-md-4 pt-0 pb-3">
        <div class="d-flex flex-wrap justify-content-between align-items-end gap-3 mb-2">
            <div class="d-flex align-items-end gap-3">
                <img src="{{ auth()->user()->avatarUrl() }}" alt="{{ auth()->user()->name }}" class="profile-avatar-lg">
                <div class="pb-1">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h5 class="fw-bold mb-0">{{ '@' . auth()->user()->name }}</h5>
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
                <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-outline-secondary px-3">
                    <i class="bi bi-sliders me-1"></i>{{ __('messages.edit_profile') }}
                </a>
                <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-success px-3">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.sell_item') }}
                </a>
            </div>
        </div>

        @if(auth()->user()->bio)
            <p class="small text-muted mb-3">{{ auth()->user()->bio }}</p>
        @endif

        {{-- Minimalist 4-Metric Clickable Strip --}}
        <div class="row g-2 border-top pt-2">
            <div class="col-6 col-md-3">
                <a href="{{ route('seller.products.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-box-seam"></i><span>{{ __('messages.my_products') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['my_products'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.73rem;">({{ $stats['approved_products'] }} {{ __('messages.stat_active_suffix') }})</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('seller.offers.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-tag"></i><span>{{ __('messages.incoming_offers') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['incoming_offers'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.73rem;">{{ __('messages.stat_pending_suffix') }}</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('buyer.orders.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-receipt"></i><span>{{ __('messages.my_orders') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['my_orders'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.73rem;">({{ $stats['incoming_orders'] }} {{ __('messages.stat_selling_suffix') }})</span>
                    </div>
                </a>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('chat.index') }}" class="kpi-tile">
                    <div class="small text-muted d-flex align-items-center gap-1"><i class="bi bi-chat-dots"></i><span>{{ __('messages.chat_inbox') }}</span></div>
                    <div class="fs-5 fw-bold mt-1">{{ $stats['unread_messages'] }}
                        <span class="fw-normal text-muted" style="font-size: 0.73rem;">{{ __('messages.stat_unread_suffix') }}</span>
                    </div>
                </a>
            </div>
        </div>
    </div>
</div>

{{-- Clean Two-Column Workspace (Unified Hub — No Redundant Navbar Dropdowns) --}}
<div class="row g-4">
    {{-- Left Minimalist Navigation Hub --}}
    <div class="col-lg-3">
        <div class="card shadow-sm dashboard-nav p-2">
            <div class="nav-section-label">{{ __('messages.sell') }}</div>
            <div class="list-group list-group-flush mb-2">
                <a href="{{ route('seller.products.index') }}" class="list-group-item">
                    <span><i class="bi bi-box-seam me-2 text-muted"></i>{{ __('messages.my_products') }}</span>
                    <span class="badge badge-soft-neutral rounded-pill">{{ $stats['my_products'] }}</span>
                </a>
                <a href="{{ route('seller.offers.index') }}" class="list-group-item">
                    <span><i class="bi bi-tag me-2 text-muted"></i>{{ __('messages.incoming_offers') }}</span>
                    @if($stats['incoming_offers'] > 0)
                        <span class="badge badge-soft-warning rounded-pill">{{ $stats['incoming_offers'] }}</span>
                    @endif
                </a>
                <a href="{{ route('seller.orders.index') }}" class="list-group-item">
                    <span><i class="bi bi-bag-check me-2 text-muted"></i>{{ __('messages.incoming_orders') }}</span>
                    @if($stats['pending_sales'] > 0)
                        <span class="badge badge-soft-success rounded-pill">{{ $stats['pending_sales'] }}</span>
                    @endif
                </a>
            </div>

            <div class="nav-section-label border-top pt-3">{{ __('messages.buy') }}</div>
            <div class="list-group list-group-flush mb-2">
                <a href="{{ route('buyer.orders.index') }}" class="list-group-item">
                    <span><i class="bi bi-receipt me-2 text-muted"></i>{{ __('messages.my_orders') }}</span>
                    @if($stats['active_my_orders'] > 0)
                        <span class="badge badge-soft-neutral rounded-pill">{{ $stats['active_my_orders'] }}</span>
                    @endif
                </a>
                <a href="{{ route('buyer.offers.index') }}" class="list-group-item">
                    <span><i class="bi bi-cash-coin me-2 text-muted"></i>{{ __('messages.my_offers') }}</span>
                </a>
                <a href="{{ route('buyer.addresses.index') }}" class="list-group-item">
                    <span><i class="bi bi-geo-alt me-2 text-muted"></i>{{ __('messages.my_addresses') }}</span>
                </a>
                <a href="{{ route('buyer.reviews.index') }}" class="list-group-item">
                    <span><i class="bi bi-star me-2 text-muted"></i>{{ __('messages.my_reviews') }}</span>
                </a>
            </div>

            <div class="nav-section-label border-top pt-3">{{ __('messages.account_section') }}</div>
            <div class="list-group list-group-flush">
                <a href="{{ route('chat.index') }}" class="list-group-item">
                    <span><i class="bi bi-chat-dots me-2 text-muted"></i>{{ __('messages.chat_inbox') }}</span>
                    @if($stats['unread_messages'] > 0)
                        <span class="badge badge-soft-danger rounded-pill">{{ $stats['unread_messages'] }}</span>
                    @endif
                </a>
                <a href="{{ route('profile.edit') }}" class="list-group-item">
                    <span><i class="bi bi-sliders me-2 text-muted"></i>{{ __('messages.edit_profile') }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Right Clean Interactive Overview --}}
    <div class="col-lg-9">
        {{-- Subtle Action-Needed Bar --}}
        @if($stats['unread_messages'] > 0 || $stats['incoming_offers'] > 0 || $stats['pending_sales'] > 0)
            <div class="bg-white border rounded-3 px-3 py-2 mb-3 d-flex flex-wrap align-items-center gap-2">
                <span class="small fw-semibold text-muted me-1"><i class="bi bi-dot text-success fs-5 align-middle"></i>{{ __('messages.needs_attention') }}:</span>
                @if($stats['unread_messages'] > 0)
                    <a href="{{ route('chat.index') }}" class="badge badge-soft-danger text-decoration-none rounded-pill px-3 py-1">
                        {{ $stats['unread_messages'] }} {{ __('messages.chat_inbox') }}
                    </a>
                @endif
                @if($stats['incoming_offers'] > 0)
                    <a href="{{ route('seller.offers.index') }}" class="badge badge-soft-warning text-decoration-none rounded-pill px-3 py-1">
                        {{ $stats['incoming_offers'] }} {{ __('messages.incoming_offers') }}
                    </a>
                @endif
                @if($stats['pending_sales'] > 0)
                    <a href="{{ route('seller.orders.index') }}" class="badge badge-soft-success text-decoration-none rounded-pill px-3 py-1">
                        {{ $stats['pending_sales'] }} {{ __('messages.incoming_orders') }}
                    </a>
                @endif
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white px-4 pt-3 pb-0 border-0">
                <ul class="nav nav-underline-clean" id="memberActivityTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="sell-tab" data-bs-toggle="tab" data-bs-target="#sell-pane" type="button" role="tab">
                            <i class="bi bi-shop me-1"></i>{{ __('messages.selling_activity') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="buy-tab" data-bs-toggle="tab" data-bs-target="#buy-pane" type="button" role="tab">
                            <i class="bi bi-bag me-1"></i>{{ __('messages.buying_activity') }}
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="chat-tab" data-bs-toggle="tab" data-bs-target="#chat-pane" type="button" role="tab">
                            <i class="bi bi-chat-dots me-1"></i>{{ __('messages.chat_inbox') }}
                            @if($stats['unread_messages'] > 0)
                                <span class="badge badge-soft-danger ms-1">{{ $stats['unread_messages'] }}</span>
                            @endif
                        </button>
                    </li>
                </ul>
            </div>

            <div class="card-body p-4">
                <div class="tab-content" id="memberActivityContent">
                    {{-- Selling Pane --}}
                    <div class="tab-pane fade show active" id="sell-pane" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 small text-uppercase text-muted">{{ __('messages.incoming_offers') }}</h6>
                            <a href="{{ route('seller.offers.index') }}" class="small text-success text-decoration-none fw-semibold">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded-3 mb-4">
                            @forelse($recentIncomingOffers as $offer)
                                <div class="list-group-item py-2 px-3 d-flex justify-content-between align-items-center gap-2">
                                    <div class="overflow-hidden">
                                        <a href="{{ route('products.show', $offer->product) }}" class="fw-semibold text-dark text-decoration-none d-block text-truncate small">
                                            {{ $offer->product->title }}
                                        </a>
                                        <div class="small text-muted">
                                            {{ '@' . $offer->buyer->name }} &middot; <strong class="text-success">{{ $offer->formattedPrice() }}</strong>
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
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-2" title="{{ __('messages.accept_offer') }}">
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
                                                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-2" title="{{ __('messages.reject_offer') }}">
                                                    <i class="bi bi-x-lg"></i>
                                                </button>
                                            </form>
                                        @else
                                            <span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 small text-uppercase text-muted">{{ __('messages.incoming_orders') }}</h6>
                            <a href="{{ route('seller.orders.index') }}" class="small text-success text-decoration-none fw-semibold">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded-3">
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
                                           class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="{{ __('messages.open_inapp_chat') }}">
                                            <i class="bi bi-chat-dots"></i>
                                        </a>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Buying Pane --}}
                    <div class="tab-pane fade" id="buy-pane" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 small text-uppercase text-muted">{{ __('messages.my_orders') }}</h6>
                            <a href="{{ route('buyer.orders.index') }}" class="small text-success text-decoration-none fw-semibold">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded-3 mb-4">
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
                                <div class="text-center text-muted py-3 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 small text-uppercase text-muted">{{ __('messages.my_offers') }}</h6>
                            <a href="{{ route('buyer.offers.index') }}" class="small text-success text-decoration-none fw-semibold">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded-3">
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
                                            <a href="{{ route('buyer.checkout.show', ['product' => $offer->product_id, 'offer_id' => $offer->id]) }}" class="btn btn-sm btn-success rounded-pill">
                                                {{ __('messages.buy_now') }}
                                            </a>
                                        @else
                                            <span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="text-center text-muted py-3 small">{{ __('messages.no_data') }}</div>
                            @endforelse
                        </div>
                    </div>

                    {{-- Messages Pane --}}
                    <div class="tab-pane fade" id="chat-pane" role="tabpanel">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <h6 class="fw-bold mb-0 small text-uppercase text-muted">{{ __('messages.chat_inbox') }}</h6>
                            <a href="{{ route('chat.index') }}" class="small text-success text-decoration-none fw-semibold">{{ __('messages.view_detail') }} &rarr;</a>
                        </div>
                        <div class="list-group list-group-flush border rounded-3">
                            @forelse($recentConversations as $conv)
                                <a href="{{ route('chat.show', ['product' => $conv->product->id, 'user' => $conv->other_user->id]) }}"
                                   class="list-group-item list-group-item-action py-2 px-3 d-flex align-items-center gap-3">
                                    <img src="{{ $conv->product->imageUrl() }}" alt="{{ $conv->product->title }}"
                                         style="width: 44px; height: 44px; object-fit: cover;" class="rounded border flex-shrink-0">
                                    <div class="flex-grow-1 overflow-hidden">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <span class="fw-semibold text-dark small">{{ '@' . $conv->other_user->name }} <span class="text-muted fw-normal">&middot; {{ $conv->product->title }}</span></span>
                                            <small class="text-muted">{{ $conv->latest_message->created_at->diffForHumans() }}</small>
                                        </div>
                                        <div class="small text-muted text-truncate">{{ $conv->latest_message->body }}</div>
                                    </div>
                                    @if($conv->unread_count > 0)
                                        <span class="badge badge-soft-danger rounded-pill">{{ $conv->unread_count }}</span>
                                    @else
                                        <i class="bi bi-chevron-right text-muted small"></i>
                                    @endif
                                </a>
                            @empty
                                <div class="text-center text-muted py-4 small">{{ __('messages.no_messages_yet') }}</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
