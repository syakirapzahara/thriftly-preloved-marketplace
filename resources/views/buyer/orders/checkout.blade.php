@extends('layouts.app')

@section('title', __('messages.checkout_title'))

@section('content')
<div class="d-flex flex-wrap align-items-center gap-2 mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.checkout_title') }}</h4>
    <span class="badge badge-soft-success rounded-pill px-3 py-2">
        <i class="bi bi-shield-check me-1"></i>{{ __('messages.no_inapp_payment_badge') }}
    </span>
</div>

<div class="alert alert-light border shadow-sm d-flex gap-3 align-items-start mb-4">
    <i class="bi bi-info-circle-fill text-success fs-5 mt-1"></i>
    <div class="small">
        <strong class="d-block">{{ __('messages.platform_disclaimer_title') }}</strong>
        <span class="text-muted">{{ __('messages.no_inapp_payment_note') }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong><i class="bi bi-geo-alt text-success me-2"></i>{{ __('messages.select_address') }}</strong>
                <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-outline-success rounded-pill">+ {{ __('messages.add_address') }}</a>
            </div>
            <div class="card-body p-4">
                @if($addresses->isEmpty())
                    <div class="alert alert-warning mb-0">
                        {{ __('messages.no_addresses') }}
                        <div class="mt-2">
                            <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-success rounded-pill">+ {{ __('messages.add_address') }}</a>
                        </div>
                    </div>
                @else
                    <form action="{{ route('buyer.checkout.store', $product) }}" method="POST"
                          data-confirm="true"
                          data-confirm-title="{{ __('messages.confirm_order') }}"
                          data-confirm-message="{{ __('messages.confirm_submit_proposal') }}"
                          data-confirm-btn="{{ __('messages.confirm_order') }}"
                          data-confirm-variant="success">
                        @csrf
                        @if($offer)
                            <input type="hidden" name="offer_id" value="{{ $offer->id }}">
                        @endif

                        @foreach($addresses as $address)
                            <div class="form-check border rounded-3 p-3 mb-2">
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

                        <hr class="my-4">

                        <h6 class="fw-bold mb-2"><i class="bi bi-arrow-left-right text-success me-2"></i>{{ __('messages.handover_method') }}</h6>
                        <div class="form-check border rounded-3 p-3 mb-2">
                            <input class="form-check-input ms-0 me-2" type="radio" name="handover_method" id="method_cod" value="cod"
                                   {{ old('handover_method', 'cod') === 'cod' ? 'checked' : '' }} required>
                            <label class="form-check-label d-block ps-4" for="method_cod">
                                <strong><i class="bi bi-people-fill text-success me-1"></i>{{ __('messages.method_cod') }}</strong>
                            </label>
                        </div>
                        <div class="form-check border rounded-3 p-3 mb-3">
                            <input class="form-check-input ms-0 me-2" type="radio" name="handover_method" id="method_direct" value="direct_transfer"
                                   {{ old('handover_method') === 'direct_transfer' ? 'checked' : '' }} required>
                            <label class="form-check-label d-block ps-4" for="method_direct">
                                <strong><i class="bi bi-send-check text-primary me-1"></i>{{ __('messages.method_direct_transfer') }}</strong>
                            </label>
                        </div>

                        <div class="mb-3">
                            <label for="buyer_note" class="form-label fw-semibold">{{ __('messages.buyer_note') }}</label>
                            <textarea name="buyer_note" id="buyer_note" rows="2" class="form-control @error('buyer_note') is-invalid @enderror"
                                      placeholder="{{ __('messages.buyer_note_placeholder') }}">{{ old('buyer_note') }}</textarea>
                            @error('buyer_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill fw-semibold">
                            <i class="bi bi-bag-check-fill me-1"></i>{{ __('messages.confirm_order') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <strong>{{ __('messages.order_summary') }}</strong>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3 align-items-center mb-3">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width: 64px; height: 64px; object-fit: cover;" class="rounded border">
                    <div>
                        <div class="fw-semibold">{{ $product->title }}</div>
                        <div class="small text-muted">{{ $product->brand }} · {{ $product->size }} · {{ __('messages.grade_short_' . $product->condition_grade) }}</div>
                    </div>
                </div>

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
