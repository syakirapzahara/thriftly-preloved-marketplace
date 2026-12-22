@extends('layouts.app')

@section('title', __('messages.incoming_orders'))

@section('content')
<h4 class="mb-3">{{ __('messages.incoming_orders') }}</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.order_code') }}</th>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.buyer') }} &amp; {{ __('messages.shipping_address') }}</th>
                    <th>{{ __('messages.total_payment') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.tracking_number') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><code>{{ $order->order_code }}</code></td>
                        <td class="fw-semibold">{{ $order->product->title }}</td>
                        <td class="small">
                            <strong>{{ $order->buyer->name }}</strong><br>
                            {{ $order->address->address_line }}, {{ $order->address->city }} {{ $order->address->postal_code }}
                        </td>
                        <td class="fw-semibold">{{ $order->formattedPrice() }}</td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                        <td style="min-width: 220px;">
                            @if($order->status === 'paid')
                                <form action="{{ route('seller.orders.tracking', $order) }}" method="POST">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="tracking_number" class="form-control" placeholder="JNE / J&T / SiCepat..." required>
                                        <button type="submit" class="btn btn-success">{{ __('messages.save') }}</button>
                                    </div>
                                </form>
                            @elseif($order->tracking_number)
                                <code>{{ $order->tracking_number }}</code>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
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
