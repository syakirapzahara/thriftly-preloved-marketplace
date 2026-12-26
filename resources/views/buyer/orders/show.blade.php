@extends('layouts.app')

@section('title', __('messages.order_detail'))

@section('content')
<div class="mb-3">
    <a href="{{ route('buyer.orders.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('messages.back') }}
    </a>
</div>

{{-- Visual 3-Step Direct Deal Progress Stepper --}}
@if($order->status !== 'cancelled')
    @php
        $steps = [
            ['key' => 'pending', 'icon' => 'bi-hourglass-split', 'label' => __('messages.order_status_pending')],
            ['key' => 'in_progress', 'icon' => 'bi-chat-dots', 'label' => __('messages.order_status_in_progress')],
            ['key' => 'completed', 'icon' => 'bi-check-circle', 'label' => __('messages.order_status_completed')],
        ];
        $statusOrder = ['pending' => 0, 'in_progress' => 1, 'completed' => 2];
        $currentIndex = $statusOrder[$order->status] ?? 0;
        $progressPct = ($currentIndex / 2) * 100;
    @endphp
    <div class="card shadow-sm mb-4">
        <div class="card-body py-3 px-4">
            <div class="progress mb-3" style="height: 6px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progressPct }}%"></div>
            </div>
            <div class="row text-center g-2">
                @foreach($steps as $idx => $step)
                    <div class="col">
                        <div class="order-step-dot mx-auto mb-1 {{ $idx <= $currentIndex ? 'bg-success text-white' : 'bg-light text-muted border' }}">
                            <i class="bi {{ $step['icon'] }}"></i>
                        </div>
                        <div class="small {{ $idx <= $currentIndex ? 'fw-semibold text-success' : 'text-muted' }}" style="font-size: 0.8rem;">
                            {{ $step['label'] }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong><i class="bi bi-receipt text-success me-2"></i>{{ __('messages.order_detail') }} — <code>{{ $order->order_code }}</code></strong>
                <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                    <img src="{{ $order->product->imageUrl() }}" alt="{{ $order->product->title }}" style="width: 68px; height: 68px; object-fit: cover;" class="rounded border">
                    <div>
                        <div class="fw-bold">{{ $order->product->title }}</div>
                        <div class="small text-muted">{{ __('messages.seller') }}: {{ $order->seller->name }} ({{ $order->seller->phone ?: '-' }})</div>
                        <div class="fw-bold text-success">{{ $order->formattedPrice() }}</div>
                    </div>
                </div>

                <p class="mb-2 small">
                    <strong><i class="bi bi-arrow-left-right text-success me-1"></i>{{ __('messages.handover_method') }}:</strong>
                    <span class="badge bg-light text-dark border ms-1">{{ __('messages.method_' . $order->handover_method) }}</span>
                </p>

                @php $addr = $order->shippingSnapshot(); @endphp
                <p class="mb-2 small">
                    <strong><i class="bi bi-geo-alt text-success me-1"></i>{{ __('messages.shipping_address') }}:</strong><br>
                    {{ $addr['recipient_name'] }} ({{ $addr['phone'] }})<br>
                    {{ $addr['address_line'] }}, {{ $addr['city'] }} {{ $addr['postal_code'] }}
                </p>

                @if($order->buyer_note)
                    <div class="alert alert-light border py-2 mb-2 small">
                        <strong>{{ __('messages.buyer_note') }}:</strong> {{ $order->buyer_note }}
                    </div>
                @endif

                @if($order->seller_note)
                    <div class="alert alert-soft-success py-2 mb-2 small">
                        <strong><i class="bi bi-chat-left-text me-1"></i>{{ __('messages.seller_note') }}:</strong> {{ $order->seller_note }}
                    </div>
                @endif

                @if($order->status === 'cancelled')
                    <div class="alert alert-danger border-0 py-2 mb-0 small">
                        <strong><i class="bi bi-x-circle me-1"></i>{{ __('messages.cancelled_by_label') }}:</strong>
                        {{ $order->cancelledBy ? '@' . $order->cancelledBy->name : '-' }}
                        @if($order->cancel_reason)
                            <div class="mt-1">{{ $order->cancel_reason }}</div>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @if($order->status === 'in_progress')
            <div class="card shadow-sm border-success mb-3">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="small fw-semibold"><i class="bi bi-check2-circle text-success me-1"></i>{{ __('messages.order_status_in_progress') }}</span>
                    <form action="{{ route('buyer.orders.confirm-received', $order) }}" method="POST"
                          data-confirm="true"
                          data-confirm-title="{{ __('messages.confirm_received') }}"
                          data-confirm-message="{{ __('messages.confirm_complete_order') }}"
                          data-confirm-btn="{{ __('messages.confirm_received') }}"
                          data-confirm-variant="success"
                          data-confirm-check="true">
                        @csrf
                        <button type="submit" class="btn btn-success rounded-pill px-4">
                            <i class="bi bi-check-circle-fill me-1"></i>{{ __('messages.confirm_received') }}
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if(in_array($order->status, ['pending', 'in_progress']))
            <div class="card shadow-sm mb-3">
                <div class="card-body py-3">
                    <form action="{{ route('buyer.orders.cancel', $order) }}" method="POST"
                          data-confirm="true"
                          data-confirm-title="{{ __('messages.cancel_order') }}"
                          data-confirm-message="{{ __('messages.confirm_cancel_order') }}"
                          data-confirm-btn="{{ __('messages.cancel_order') }}"
                          data-confirm-variant="danger"
                          data-confirm-check="true">
                        @csrf
                        <label for="cancel_reason" class="form-label small fw-semibold text-muted mb-1">{{ __('messages.cancel_reason_label') }}</label>
                        <div class="input-group input-group-sm">
                            <input type="text" name="cancel_reason" id="cancel_reason" class="form-control"
                                   placeholder="{{ __('messages.cancel_reason_placeholder') }}">
                            <button type="submit" class="btn btn-outline-danger">
                                <i class="bi bi-x-circle me-1"></i>{{ __('messages.cancel_order') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

        @if($order->status === 'completed' && ! $order->review)
            <div class="card shadow-sm border-success">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-semibold"><i class="bi bi-star-fill text-warning me-2"></i>{{ __('messages.write_review') }}</span>
                    <a href="{{ route('buyer.reviews.create', $order) }}" class="btn btn-sm btn-success rounded-pill px-4">{{ __('messages.write_review') }}</a>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white py-3">
                <strong><i class="bi bi-chat-dots text-success me-2"></i>{{ __('messages.seller') }}</strong>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ $order->seller->avatarUrl() }}" alt="{{ $order->seller->name }}" class="avatar-img" style="width: 38px; height: 38px;">
                    <div>
                        <div class="fw-semibold">{{ '@' . $order->seller->name }}</div>
                        <small class="text-muted">{{ $order->seller->phone ?: '-' }}</small>
                    </div>
                </div>
                <a href="{{ route('chat.show', ['product' => $order->product_id, 'user' => $order->seller_id]) }}" class="btn btn-success w-100 rounded-pill mb-2">
                    <i class="bi bi-chat-dots-fill me-1"></i>{{ __('messages.open_inapp_chat') }}
                </a>
                @php
                    $waUrl = $order->seller->whatsappUrl("Halo @{$order->seller->name}, saya ingin koordinasi proposal Thriftly {$order->order_code} ({$order->product->title}).");
                @endphp
                @if($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-success w-100 rounded-pill">
                        <i class="bi bi-whatsapp me-1"></i>{{ __('messages.chat_seller_wa') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="alert alert-light border small mb-0">
            <strong class="d-block mb-1"><i class="bi bi-shield-exclamation text-warning me-1"></i>{{ __('messages.platform_disclaimer_title') }}</strong>
            <span class="text-muted">{{ __('messages.platform_disclaimer_body') }}</span>
        </div>
    </div>
</div>
@endsection
