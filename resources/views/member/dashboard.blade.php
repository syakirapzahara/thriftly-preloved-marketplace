@extends('layouts.app')

@section('title', __('messages.dashboard'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <div>
        <h4 class="mb-0">{{ __('messages.dashboard') }} — {{ auth()->user()->name }}</h4>
        <small class="text-muted">{{ __('messages.role_member') }}</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('home') }}" class="btn btn-sm btn-outline-success">{{ __('messages.catalog') }}</a>
        <a href="{{ route('seller.products.create') }}" class="btn btn-sm btn-success">+ {{ __('messages.sell_item') }}</a>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.my_products') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['my_products'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.incoming_offers') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['incoming_offers'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.incoming_orders') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['incoming_orders'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.my_orders') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['my_orders'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <h6 class="text-uppercase text-muted fw-bold small mb-2">{{ __('messages.selling_activity') }}</h6>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.incoming_offers') }}</strong>
                <a href="{{ route('seller.offers.index') }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.product') }}</th>
                            <th>{{ __('messages.offered_price') }}</th>
                            <th>{{ __('messages.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentIncomingOffers as $offer)
                            <tr>
                                <td>{{ $offer->product->title }}</td>
                                <td>{{ $offer->formattedPrice() }}</td>
                                <td><span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.incoming_orders') }}</strong>
                <a href="{{ route('seller.orders.index') }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.order_code') }}</th>
                            <th>{{ __('messages.product') }}</th>
                            <th>{{ __('messages.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentSales as $order)
                            <tr>
                                <td><code>{{ $order->order_code }}</code></td>
                                <td>{{ $order->product->title }}</td>
                                <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <h6 class="text-uppercase text-muted fw-bold small mb-2">{{ __('messages.buying_activity') }}</h6>

        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.my_orders') }}</strong>
                <a href="{{ route('buyer.orders.index') }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.order_code') }}</th>
                            <th>{{ __('messages.product') }}</th>
                            <th>{{ __('messages.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentOrders as $order)
                            <tr>
                                <td><a href="{{ route('buyer.orders.show', $order) }}"><code>{{ $order->order_code }}</code></a></td>
                                <td>{{ $order->product->title }}</td>
                                <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.my_offers') }}</strong>
                <a href="{{ route('buyer.offers.index') }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.product') }}</th>
                            <th>{{ __('messages.offered_price') }}</th>
                            <th>{{ __('messages.status') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentMyOffers as $offer)
                            <tr>
                                <td>{{ $offer->product->title }}</td>
                                <td>{{ $offer->formattedPrice() }}</td>
                                <td><span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
