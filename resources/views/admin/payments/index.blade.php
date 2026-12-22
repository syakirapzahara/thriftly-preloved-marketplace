@extends('layouts.app')

@section('title', __('messages.payments'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="mb-0">{{ __('messages.payments') }}</h4>
    <div class="btn-group btn-group-sm">
        @foreach(['waiting_verification', 'pending_payment', 'paid', 'shipped', 'completed', 'cancelled'] as $st)
            <a href="{{ route('admin.payments.index', ['status' => $st]) }}"
               class="btn {{ $status === $st ? 'btn-success' : 'btn-outline-secondary' }}">
                {{ __('messages.order_status_' . $st) }}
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
                    <th>{{ __('messages.buyer') }}</th>
                    <th>{{ __('messages.total_payment') }}</th>
                    <th>{{ __('messages.payment_proof') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr>
                        <td><code>{{ $order->order_code }}</code></td>
                        <td>{{ $order->product->title }}</td>
                        <td>{{ $order->buyer->name }}</td>
                        <td class="fw-semibold">{{ $order->formattedPrice() }}</td>
                        <td>
                            @if($order->payment_proof)
                                <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    {{ __('messages.view_detail') }}
                                </a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td><span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span></td>
                        <td class="text-end">
                            @if($order->status === 'waiting_verification')
                                <form action="{{ route('admin.payments.verify', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success">{{ __('messages.verify_payment') }}</button>
                                </form>
                                <form action="{{ route('admin.payments.reject', $order) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.reject_payment') }}</button>
                                </form>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $orders->links() }}</div>
@endsection
