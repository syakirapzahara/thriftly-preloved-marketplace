@extends('layouts.app')

@section('title', __('messages.orders_monitor'))

@section('content')
<a href="{{ route('admin.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-1">{{ __('messages.orders_monitor') }}</h4>
        <div class="small text-muted">{{ __('messages.platform_disclaimer_body') }}</div>
    </div>
    <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('admin.orders.index', ['status' => 'all']) }}"
           class="btn btn-sm category-pill {{ $status === 'all' ? 'active' : '' }}">
            {{ __('messages.all_status') }} <span class="ms-1 opacity-75">({{ $totalCount }})</span>
        </a>
        @foreach(['pending', 'in_progress', 'completed', 'cancelled'] as $st)
            <a href="{{ route('admin.orders.index', ['status' => $st]) }}"
               class="btn btn-sm category-pill {{ $status === $st ? 'active' : '' }}">
                {{ __('messages.order_status_' . $st) }} <span class="ms-1 opacity-75">({{ $counts[$st] ?? 0 }})</span>
            </a>
        @endforeach
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('messages.order_code') }}</th>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.seller') }} &rarr; {{ __('messages.buyer') }}</th>
                    <th>{{ __('messages.handover_method') }}</th>
                    <th>{{ __('messages.total_payment') }}</th>
                    <th>{{ __('messages.status') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td class="text-nowrap"><code>{{ $order->order_code }}</code></td>
                        <td class="fw-semibold">{{ $order->product->title }}</td>
                        <td class="small text-secondary">{{ '@' . $order->seller->name }} &rarr; {{ '@' . $order->buyer->name }}</td>
                        <td>
                            <span class="badge badge-soft-neutral">
                                {{ __('messages.method_' . $order->handover_method) }}
                            </span>
                        </td>
                        <td class="fw-semibold text-success text-nowrap">{{ $order->formattedPrice() }}</td>
                        <td>
                            <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
                            @if($order->status === 'cancelled' && $order->cancelledBy)
                                <div class="small text-muted mt-1">{{ __('messages.cancelled_by_label') }}: {{ '@' . $order->cancelledBy->name }}</div>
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

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
