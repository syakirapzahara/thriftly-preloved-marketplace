@extends('layouts.app')

@section('title', __('messages.checkout_title'))

@section('content')
<a href="{{ route('products.show', $product) }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.back') }}
</a>

<div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.checkout_title') }}</h4>
    <span class="badge badge-soft-success">{{ __('messages.no_inapp_payment_badge') }}</span>
</div>

<div class="alert alert-light border d-flex gap-2 align-items-start py-2 px-3 mb-4 small">
    <i class="bi bi-info-circle text-success mt-1 flex-shrink-0"></i>
    <div>
        <strong class="text-dark">{{ __('messages.platform_disclaimer_title') }}:</strong>
        <span class="text-muted">{{ __('messages.no_inapp_payment_note') }}</span>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7">
        <div class="card">
            <div class="card-header bg-white d-flex justify-content-between align-items-center py-3">
                <strong class="small text-uppercase text-muted" style="letter-spacing: 0.04em;">{{ __('messages.select_address') }}</strong>
                <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_address') }}
                </a>
            </div>
            <div class="card-body p-4">
                @if($addresses->isEmpty())
                    <div class="alert alert-warning border-0 mb-0 small">
                        {{ __('messages.no_addresses') }}
                        <div class="mt-2">
                            <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-success">
                                <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_address') }}
                            </a>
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

                        <div class="d-grid gap-2 mb-4">
                            @foreach($addresses as $address)
                                @php $checked = ($loop->first || $address->is_default); @endphp
                                <label class="selectable-card {{ $checked ? 'is-selected' : '' }}" for="addr_{{ $address->id }}">
                                    <div class="d-flex align-items-start gap-2">
                                        <input class="form-check-input mt-1 flex-shrink-0" type="radio" name="address_id"
                                               id="addr_{{ $address->id }}" value="{{ $address->id }}"
                                               {{ $checked ? 'checked' : '' }} required>
                                        <div class="small">
                                            <div class="fw-semibold text-dark">
                                                {{ $address->recipient_name }}
                                                <span class="fw-normal text-muted">&middot; {{ $address->phone }}</span>
                                                @if($address->is_default)
                                                    <span class="badge badge-soft-success ms-1">{{ __('messages.default_badge') }}</span>
                                                @endif
                                            </div>
                                            <div class="text-muted mt-1">{{ $address->address_line }}, {{ $address->city }} {{ $address->postal_code }}</div>
                                        </div>
                                    </div>
                                </label>
                            @endforeach
                        </div>

                        <div class="spec-label mb-2">{{ __('messages.handover_method') }}</div>
                        <div class="d-grid gap-2 mb-4">
                            <label class="selectable-card {{ old('handover_method', 'cod') === 'cod' ? 'is-selected' : '' }}" for="method_cod">
                                <div class="d-flex align-items-center gap-2">
                                    <input class="form-check-input flex-shrink-0" type="radio" name="handover_method" id="method_cod" value="cod"
                                           {{ old('handover_method', 'cod') === 'cod' ? 'checked' : '' }} required>
                                    <span class="small fw-semibold text-dark">{{ __('messages.method_cod') }}</span>
                                </div>
                            </label>
                            <label class="selectable-card {{ old('handover_method') === 'direct_transfer' ? 'is-selected' : '' }}" for="method_direct">
                                <div class="d-flex align-items-center gap-2">
                                    <input class="form-check-input flex-shrink-0" type="radio" name="handover_method" id="method_direct" value="direct_transfer"
                                           {{ old('handover_method') === 'direct_transfer' ? 'checked' : '' }} required>
                                    <span class="small fw-semibold text-dark">{{ __('messages.method_direct_transfer') }}</span>
                                </div>
                            </label>
                        </div>

                        <div class="mb-4">
                            <label for="buyer_note" class="form-label small fw-semibold">{{ __('messages.buyer_note') }}</label>
                            <textarea name="buyer_note" id="buyer_note" rows="2" class="form-control @error('buyer_note') is-invalid @enderror"
                                      placeholder="{{ __('messages.buyer_note_placeholder') }}">{{ old('buyer_note') }}</textarea>
                            @error('buyer_note')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <button type="submit" class="btn btn-success w-100 py-2 fw-semibold">
                            {{ __('messages.confirm_order') }}
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card">
            <div class="card-header bg-white py-3">
                <strong class="small text-uppercase text-muted" style="letter-spacing: 0.04em;">{{ __('messages.order_summary') }}</strong>
            </div>
            <div class="card-body">
                <div class="d-flex gap-3 align-items-center mb-3 pb-3 border-bottom">
                    <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width: 60px; height: 60px; object-fit: cover;" class="rounded border flex-shrink-0">
                    <div class="overflow-hidden">
                        <div class="fw-semibold small text-truncate">{{ $product->title }}</div>
                        <div class="small text-muted">{{ $product->brand }} &middot; {{ $product->size }} &middot; {{ __('messages.grade_short_' . $product->condition_grade) }}</div>
                    </div>
                </div>

                <div class="d-flex justify-content-between small text-muted mb-1">
                    <span>{{ __('messages.original_price') }}</span>
                    <span>{{ $product->formattedPrice() }}</span>
                </div>

                @if($offer)
                    <div class="d-flex justify-content-between small text-success mb-1">
                        <span>{{ __('messages.deal_price') }}</span>
                        <span class="fw-semibold">{{ $offer->formattedPrice() }}</span>
                    </div>
                @endif

                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>{{ __('messages.total_payment') }}</span>
                    <span class="text-success fs-5">Rp {{ number_format($finalPrice, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.querySelectorAll('.selectable-card input[type="radio"]').forEach(radio => {
    radio.addEventListener('change', () => {
        document.querySelectorAll(`input[name="${radio.name}"]`).forEach(r => {
            r.closest('.selectable-card')?.classList.toggle('is-selected', r.checked);
        });
    });
});
</script>
@endpush
