@extends('layouts.app')

@section('title', __('messages.checkout_title'))

@section('content')
<h4 class="mb-3">{{ __('messages.checkout_title') }}</h4>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.select_address') }}</strong>
                <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-outline-success">+ {{ __('messages.add_address') }}</a>
            </div>
            <div class="card-body">
                @if($addresses->isEmpty())
                    <div class="alert alert-warning mb-0">
                        {{ __('messages.no_addresses') }}
                        <div class="mt-2">
                            <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-success">+ {{ __('messages.add_address') }}</a>
                        </div>
                    </div>
                @else
                    <form action="{{ route('buyer.checkout.store', $product) }}" method="POST">
                        @csrf
                        @if($offer)
                            <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                        @endif

                        @foreach($addresses as $address)
                            <div class="form-check border rounded p-3 mb-2">
                                <input class="form-check-input ms-0 me-2" type="radio" name="address_id"
                                       id="addr_{{ $address->id }}" value="{{ $address->id }}"
                                       {{ ($loop->first || $address->is_default) ? 'checked' : '' }} required>
                                <label class="form-check-label d-block ps-4" for="addr_{{ $address->id }}">
                                    <strong>{{ $address->recipient_name }}</strong> ({{ $address->phone }})
                                    @if($address->is_default)
                                        <span class="badge bg-success ms-1">{{ __('messages.default_badge') }}</span>
                                    @endif
                                    <div class="small text-muted">{{ $address->address_line }}, {{ $address->city }} {{ $address->postal_code }}</div>
                                </label>
                            </div>
                        @endforeach

                        <button type="submit" class="btn btn-success w-100 mt-3">{{ __('messages.confirm_order') }}</button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <strong>{{ __('messages.order_summary') }}</strong>
            </div>
            <div class="card-body">
                <div class="fw-semibold">{{ $product->title }}</div>
                <div class="small text-muted mb-3">{{ $product->brand }} · {{ $product->size }} · {{ __('messages.grade_short_' . $product->condition_grade) }}</div>

                <div class="d-flex justify-content-between small mb-1">
                    <span>{{ __('messages.original_price') }}</span>
                    <span>{{ $product->formattedPrice() }}</span>
                </div>

                @if($offer)
                    <div class="d-flex justify-content-between small text-success mb-1">
                        <span>{{ __('messages.deal_price') }}</span>
                        <span>{{ $offer->formattedPrice() }}</span>
                    </div>
                @endif

                <hr>
                <div class="d-flex justify-content-between fw-bold fs-5">
                    <span>{{ __('messages.total_payment') }}</span>
                    <span class="text-success">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
