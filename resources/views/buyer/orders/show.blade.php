@extends('layouts.app')

@section('title', __('messages.order_detail'))

@section('content')
<div class="mb-3">
    <a href="{{ route('buyer.orders.index') }}" class="btn btn-sm btn-outline-secondary">&larr; {{ __('messages.back') }}</a>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm mb-3">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.order_detail') }} — <code>{{ $order->order_code }}</code></strong>
                <span class="badge {{ $order->statusBadgeClass() }}">{{ __('messages.order_status_' . $order->status) }}</span>
            </div>
            <div class="card-body">
                <p class="mb-1"><strong>{{ __('messages.product') }}:</strong> {{ $order->product->title }}</p>
                <p class="mb-1"><strong>{{ __('messages.seller') }}:</strong> {{ $order->seller->name }}</p>
                <p class="mb-1"><strong>{{ __('messages.total_payment') }}:</strong> <span class="text-success fw-bold">{{ $order->formattedPrice() }}</span></p>
                <p class="mb-1"><strong>{{ __('messages.shipping_address') }}:</strong> {{ $order->address->recipient_name }} — {{ $order->address->address_line }}, {{ $order->address->city }} {{ $order->address->postal_code }}</p>
                @if($order->tracking_number)
                    <p class="mb-0"><strong>{{ __('messages.tracking_number') }}:</strong> <code>{{ $order->tracking_number }}</code></p>
                @endif
            </div>
        </div>

        @if($order->status === 'pending_payment')
            <div class="card shadow-sm border-warning">
                <div class="card-header bg-warning bg-opacity-10">
                    <strong>{{ __('messages.payment_instruction') }}</strong>
                </div>
                <div class="card-body">
                    <p class="small mb-3">{{ __('messages.payment_bank_info') }}</p>
                    <form action="{{ route('buyer.orders.upload-payment', $order) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="payment_proof" class="form-label">{{ __('messages.payment_proof') }} (JPG/PNG/WEBP, max 2MB)</label>
                            <input type="file" name="payment_proof" id="payment_proof" accept="image/*"
                                   class="form-control @error('payment_proof') is-invalid @enderror" required>
                            @error('payment_proof')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <button type="submit" class="btn btn-success">{{ __('messages.upload_payment_proof') }}</button>
                    </form>

                    <hr>
                    <form action="{{ route('buyer.orders.cancel', $order) }}" method="POST" onsubmit="return confirm('{{ __('messages.confirm_delete') }}')">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.cancel_order') }}</button>
                    </form>
                </div>
            </div>
        @endif

        @if($order->status === 'shipped')
            <div class="card shadow-sm border-success">
                <div class="card-body">
                    <form action="{{ route('buyer.orders.confirm-received', $order) }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-success">{{ __('messages.confirm_received') }}</button>
                    </form>
                </div>
            </div>
        @endif

        @if($order->status === 'completed' && ! $order->review)
            <div class="card shadow-sm border-success">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <span>{{ __('messages.write_review') }}</span>
                    <a href="{{ route('buyer.reviews.create', $order) }}" class="btn btn-sm btn-success">{{ __('messages.write_review') }}</a>
                </div>
            </div>
        @endif
    </div>

    <div class="col-md-5">
        @if($order->payment_proof)
            <div class="card shadow-sm">
                <div class="card-header bg-white"><strong>{{ __('messages.payment_proof') }}</strong></div>
                <div class="card-body text-center">
                    <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Payment proof" class="img-fluid rounded border" style="max-height: 360px;">
                </div>
            </div>
        @endif
    </div>
</div>
@endsection
