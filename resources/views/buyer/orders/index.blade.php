@extends('layouts.app')

@section('title', __('messages.my_orders'))

@section('content')
<h4 class="mb-3">{{ __('messages.my_orders') }}</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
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
                        <td><code>{{ $order->order_code }}</code></td>
                        <td>
                            <div class="fw-semibold">{{ $order->product->title }}</div>
                            <small class="text-muted">{{ $order->seller->name }}</small>
                        </td>
                        <td class="fw-semibold">{{ $order->formattedPrice() }}</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
