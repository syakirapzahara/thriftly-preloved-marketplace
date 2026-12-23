@extends('layouts.app')

@section('title', __('messages.orders_monitor'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div>
        <h4 class="fw-bold mb-0">{{ __('messages.orders_monitor') }}</h4>
        <small class="text-muted">{{ __('messages.platform_disclaimer_body') }}</small>
    </div>
    <div class="d-flex flex-wrap gap-1">
        <a href="{{ route('admin.orders.index', ['status' => 'all']) }}"
           class="btn btn-sm rounded-pill {{ $status === 'all' ? 'btn-success' : 'btn-outline-secondary' }}">
            {{ __('messages.all_status') }}
            <span class="badge {{ $status === 'all' ? 'bg-white text-success' : 'bg-secondary' }} ms-1">{{ $totalCount }}</span>
        </a>
        @foreach(['pending', 'in_progress', 'completed', 'cancelled'] as $st)
            <a href="{{ route('admin.orders.index', ['status' => $st]) }}"
               class="btn btn-sm rounded-pill {{ $status === $st ? 'btn-success' : 'btn-outline-secondary' }}">
                {{ __('messages.order_status_' . $st) }}
                <span class="badge {{ $status === $st ? 'bg-white text-success' : 'bg-secondary' }} ms-1">{{ $counts[$st] ?? 0 }}</span>
            </a>
        @endforeach
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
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
                        <td><code>{{ $order->order_code }}</code></td>
                        <td class="fw-semibold">{{ $order->product->title }}</td>
                        <td class="small">{{ $order->seller->name }} &rarr; {{ $order->buyer->name }}</td>
                        <td>
                            <span class="badge bg-light text-dark border">
                                {{ __('messages.method_' . $order->handover_method) }}
                            </span>
                        </td>
                        <td class="fw-semibold text-success">{{ $order->formattedPrice() }}</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
