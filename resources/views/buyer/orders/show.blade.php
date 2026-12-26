@extends('layouts.app')

@section('title', __('messages.order_detail'))

@section('content')
<a href="{{ route('buyer.orders.index') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.my_orders') }}
</a>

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
    <div class="card mb-4">
        <div class="card-body py-3 px-4">
            <div class="progress mb-3" style="height: 5px;">
                <div class="progress-bar bg-success" role="progressbar" style="width: {{ $progressPct }}%"></div>
            </div>
            <div class="row text-center g-2">
                @foreach($steps as $idx => $step)
                    <div class="col">
                        <div class="order-step-dot mx-auto mb-1 {{ $idx <= $currentIndex ? 'bg-success text-white' : 'bg-light text-muted border' }}">
                            <i class="bi {{ $step['icon'] }}"></i>
                        </div>
                        <div class="small {{ $idx <= $currentIndex ? 'fw-semibold text-success' : 'text-muted' }}" style="font-size: 0.76rem;">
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
        <div class="card mb-3">
            <div class="card-header bg-white d-flex flex-wrap justify-content-between align-items-center gap-2 py-3">
                <div class="d-flex align-items-center gap-2">
                    <strong><i class="bi bi-receipt text-success me-1"></i>{{ __('messages.order_detail') }}</strong>
                    <code id="orderCodeText">{{ $order->order_code }}</code>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-1" id="copyOrderCodeBtn" title="Copy">
                        <i class="bi bi-clipboard"></i>
                    </button>
                </div>
                <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
                    <img src="{{ $order->product->imageUrl() }}" alt="{{ $order->product->title }}" style="width: 64px; height: 64px; object-fit: cover;" class="rounded border flex-shrink-0">
                    <div>
                        <a href="{{ route('products.show', $order->product) }}" class="fw-bold text-dark text-decoration-none">{{ $order->product->title }}</a>
                        <div class="small text-muted">{{ __('messages.seller') }}: {{ '@' . $order->seller->name }} ({{ $order->seller->phone ?: '-' }})</div>
                        <div class="fw-bold text-success">{{ $order->formattedPrice() }}</div>
                    </div>
                </div>

                <p class="mb-2 small">
                    <strong><i class="bi bi-arrow-left-right text-success me-1"></i>{{ __('messages.handover_method') }}:</strong>
                    <span class="badge badge-soft-neutral ms-1">{{ __('messages.method_' . $order->handover_method) }}</span>
                </p>

                @php $addr = $order->shippingSnapshot(); @endphp
                <p class="mb-2 small">
                    <strong><i class="bi bi-geo-alt text-success me-1"></i>{{ __('messages.shipping_address') }}:</strong><br>
                    {{ $addr['recipient_name'] }} ({{ $addr['phone'] }})<br>
                    <span class="text-secondary">{{ $addr['address_line'] }}, {{ $addr['city'] }} {{ $addr['postal_code'] }}</span>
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
            <div class="card border-success mb-3">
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
                        <button type="submit" class="btn btn-success px-3">
                            <i class="bi bi-check-circle me-1"></i>{{ __('messages.confirm_received') }}
                        </button>
                    </form>
                </div>
            </div>
        @endif

        @if(in_array($order->status, ['pending', 'in_progress']))
            <div class="card mb-3">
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
            <div class="card border-success">
                <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="fw-semibold small"><i class="bi bi-star-fill text-warning me-2"></i>{{ __('messages.write_review') }}</span>
                    <a href="{{ route('buyer.reviews.create', $order) }}" class="btn btn-sm btn-success px-3">{{ __('messages.write_review') }}</a>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-5">
        <div class="card mb-3">
            <div class="card-header bg-white py-3">
                <strong class="small text-uppercase text-muted" style="letter-spacing: 0.04em;">
                    <i class="bi bi-chat-dots text-success me-1"></i>{{ __('messages.seller') }}
                </strong>
            </div>
            <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-3">
                    <img src="{{ $order->seller->avatarUrl() }}" alt="{{ $order->seller->name }}" class="avatar-img" style="width: 36px; height: 36px;">
                    <div>
                        <div class="fw-semibold small">{{ '@' . $order->seller->name }}</div>
                        <small class="text-muted">{{ $order->seller->phone ?: '-' }}</small>
                    </div>
                </div>
                <a href="{{ route('chat.show', ['product' => $order->product_id, 'user' => $order->seller_id]) }}" class="btn btn-success w-100 mb-2">
                    <i class="bi bi-chat-dots me-1"></i>{{ __('messages.open_inapp_chat') }}
                </a>
                @php
                    $waUrl = $order->seller->whatsappUrl("Halo @{$order->seller->name}, saya ingin koordinasi proposal Thriftly {$order->order_code} ({$order->product->title}).");
                @endphp
                @if($waUrl)
                    <a href="{{ $waUrl }}" target="_blank" rel="noopener" class="btn btn-sm btn-outline-secondary w-100">
                        <i class="bi bi-whatsapp me-1"></i>{{ __('messages.chat_seller_wa') }}
                    </a>
                @endif
            </div>
        </div>

        <div class="alert alert-light border small mb-0">
            <strong class="d-block mb-1"><i class="bi bi-shield-check text-success me-1"></i>{{ __('messages.platform_disclaimer_title') }}</strong>
            <span class="text-muted">{{ __('messages.platform_disclaimer_body') }}</span>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const copyBtn = document.getElementById('copyOrderCodeBtn');
if (copyBtn) {
    copyBtn.addEventListener('click', () => {
        navigator.clipboard?.writeText(document.getElementById('orderCodeText').textContent.trim());
        copyBtn.innerHTML = '<i class="bi bi-check2 text-success"></i>';
        setTimeout(() => { copyBtn.innerHTML = '<i class="bi bi-clipboard"></i>'; }, 1500);
    });
}
</script>
@endpush
