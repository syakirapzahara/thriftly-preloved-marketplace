@extends('layouts.app')

@section('title', __('messages.incoming_orders'))

@section('content')
<a href="{{ route('member.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.incoming_orders') }}</h4>
</div>

<div class="alert alert-light border py-2 px-3 small mb-3">
    <strong class="text-dark">{{ __('messages.platform_disclaimer_title') }}:</strong>
    <span class="text-muted">{{ __('messages.platform_disclaimer_body') }}</span>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('messages.order_code') }}</th>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.buyer') }} &amp; {{ __('messages.handover_method') }}</th>
                    <th>{{ __('messages.total_payment') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php $addr = $order->shippingSnapshot(); @endphp
                    <tr>
                        <td class="text-nowrap">
                            <a href="{{ route('seller.orders.show', $order) }}" class="text-decoration-none">
                                <code>{{ $order->order_code }}</code>
                            </a>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $order->product->imageUrl() }}" alt="{{ $order->product->title }}" style="width: 40px; height: 40px; object-fit: cover;" class="rounded border flex-shrink-0">
                                <span class="fw-semibold">{{ $order->product->title }}</span>
                            </div>
                        </td>
                        <td class="small">
                            <div class="fw-semibold text-dark">{{ '@' . $order->buyer->name }} <span class="fw-normal text-muted">&middot; {{ $addr['phone'] }}</span></div>
                            <span class="badge badge-soft-neutral mt-1">{{ __('messages.method_' . $order->handover_method) }}</span>
                            <div class="text-muted mt-1">{{ $addr['city'] }} {{ $addr['postal_code'] }}</div>
                        </td>
                        <td class="fw-semibold text-success text-nowrap">{{ $order->formattedPrice() }}</td>
                        <td>
                            <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
                            @if($order->status === 'cancelled' && $order->cancelledBy)
                                <div class="small text-danger mt-1">{{ __('messages.cancelled_by_label') }}: {{ '@' . $order->cancelledBy->name }}</div>
                            @endif
                        </td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('chat.show', ['product' => $order->product_id, 'user' => $order->buyer_id]) }}" class="btn btn-sm btn-outline-secondary me-1" title="{{ __('messages.open_inapp_chat') }}">
                                <i class="bi bi-chat-dots"></i>
                            </a>
                            <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm {{ $order->status === 'pending' ? 'btn-success' : 'btn-outline-secondary' }}">
                                {{ __('messages.view_detail') }}
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
