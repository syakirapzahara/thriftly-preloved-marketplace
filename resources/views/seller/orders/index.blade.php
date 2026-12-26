@extends('layouts.app')

@section('title', __('messages.incoming_orders'))

@section('content')
<h4 class="fw-bold mb-2">{{ __('messages.incoming_orders') }}</h4>

<div class="alert alert-light border small mb-3">
    <i class="bi bi-info-circle text-success me-1"></i>
    <strong>{{ __('messages.platform_disclaimer_title') }}:</strong> {{ __('messages.platform_disclaimer_body') }}
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.order_code') }}</th>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.buyer') }} &amp; {{ __('messages.handover_method') }}</th>
                    <th>{{ __('messages.total_payment') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    @php $addr = $order->shippingSnapshot(); @endphp
                    <tr>
                        <td>
                            <a href="{{ route('seller.orders.show', $order) }}" class="text-decoration-none">
                                <code>{{ $order->order_code }}</code>
                            </a>
                        </td>
                        <td class="fw-semibold">{{ $order->product->title }}</td>
                        <td class="small">
                            <strong>{{ '@' . $order->buyer->name }}</strong> ({{ $addr['phone'] }})<br>
                            <span class="badge bg-light text-dark border my-1">{{ __('messages.method_' . $order->handover_method) }}</span><br>
                            {{ $addr['address_line'] }}, {{ $addr['city'] }} {{ $addr['postal_code'] }}
                            @if($order->buyer_note)
                                <div class="text-muted mt-1"><em>"{{ $order->buyer_note }}"</em></div>
                            @endif
                        </td>
                        <td class="fw-semibold text-success">{{ $order->formattedPrice() }}</td>
                        <td>
                            <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
                            @if($order->seller_note)
                                <div class="small text-muted mt-1">{{ $order->seller_note }}</div>
                            @endif
                            @if($order->status === 'cancelled' && $order->cancelledBy)
                                <div class="small text-danger mt-1">{{ __('messages.cancelled_by_label') }}: {{ '@' . $order->cancelledBy->name }}</div>
                            @endif
                        </td>
                        <td style="min-width: 260px;">
                            <a href="{{ route('seller.orders.show', $order) }}" class="btn btn-sm btn-outline-secondary rounded-pill mb-2 w-100">
                                <i class="bi bi-eye me-1"></i>{{ __('messages.view_detail') }}
                            </a>
                            <a href="{{ route('chat.show', ['product' => $order->product_id, 'user' => $order->buyer_id]) }}" class="btn btn-sm btn-success rounded-pill mb-2 w-100">
                                <i class="bi bi-chat-dots-fill me-1"></i>{{ __('messages.open_inapp_chat') }}
                            </a>
                            @php
                                $waBuyer = $order->buyer->whatsappUrl("Halo @{$order->buyer->name}, terkait proposal Thriftly {$order->order_code} ({$order->product->title}).");
                            @endphp
                            @if($waBuyer)
                                <a href="{{ $waBuyer }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success rounded-pill mb-2 w-100">
                                    <i class="bi bi-whatsapp me-1"></i>{{ __('messages.chat_buyer_wa') }}
                                </a>
                            @endif

                            @if(in_array($order->status, ['pending', 'in_progress']))
                                <form action="{{ route('seller.orders.confirm', $order) }}" method="POST" class="mb-2"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.confirm_process_order') }}"
                                      data-confirm-message="{{ __('messages.confirm_seller_process') }}"
                                      data-confirm-btn="{{ __('messages.confirm_process_order') }}"
                                      data-confirm-variant="success">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="seller_note" value="{{ $order->seller_note }}" class="form-control"
                                               placeholder="{{ __('messages.seller_note_placeholder') }}">
                                        <button type="submit" class="btn btn-success">{{ __('messages.confirm_process_order') }}</button>
                                    </div>
                                </form>
                                <form action="{{ route('seller.orders.cancel', $order) }}" method="POST"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.cancel_order') }}"
                                      data-confirm-message="{{ __('messages.confirm_cancel_order') }}"
                                      data-confirm-btn="{{ __('messages.cancel_order') }}"
                                      data-confirm-variant="danger"
                                      data-confirm-check="true">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill w-100">{{ __('messages.cancel_order') }}</button>
                                </form>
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
