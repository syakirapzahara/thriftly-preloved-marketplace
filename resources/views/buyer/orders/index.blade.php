@extends('layouts.app')

@section('title', __('messages.my_orders'))

@section('content')
<a href="{{ route('member.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<h4 class="fw-bold mb-3">{{ __('messages.my_orders') }}</h4>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('messages.order_code') }}</th>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.total_payment') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="text-nowrap"><code>{{ $order->order_code }}</code></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $order->product->imageUrl() }}" alt="{{ $order->product->title }}" style="width: 40px; height: 40px; object-fit: cover;" class="rounded border flex-shrink-0">
                                <div>
                                    <div class="fw-semibold">{{ $order->product->title }}</div>
                                    <small class="text-muted">{{ '@' . $order->seller->name }}</small>
                                </div>
                            </div>
                        </td>
                        <td class="fw-semibold text-success text-nowrap">{{ $order->formattedPrice() }}</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                        <td class="text-end text-nowrap">
                            @if($order->status === 'completed' && ! $order->review)
                                <a href="{{ route('buyer.reviews.create', $order) }}" class="btn btn-sm btn-success me-1">
                                    {{ __('messages.write_review') }}
                                </a>
                            @endif
                            <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.view_detail') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
