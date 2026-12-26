@extends('layouts.app')

@section('title', __('messages.my_offers'))

@section('content')
<h4 class="fw-bold mb-3">{{ __('messages.my_offers') }}</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.original_price') }}</th>
                    <th>{{ __('messages.offered_price') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($offers as $offer)
                    <tr>
                        <td>
                            <a href="{{ route('products.show', $offer->product) }}" class="fw-semibold text-decoration-none text-dark">
                                {{ $offer->product->title }}
                            </a>
                            @if($offer->message)
                                <div class="small text-muted">"{{ $offer->message }}"</div>
                            @endif
                        </td>
                        <td>{{ $offer->product->formattedPrice() }}</td>
                        <td class="fw-bold text-success">{{ $offer->formattedPrice() }}</td>
                        <td><span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span></td>
                        <td class="text-end">
                            @if($offer->status === 'pending' && $offer->product->status === 'approved')
                                <a href="{{ route('buyer.offers.edit', $offer) }}" class="btn btn-sm btn-outline-warning rounded-pill">{{ __('messages.edit') }}</a>
                                <form action="{{ route('buyer.offers.destroy', $offer) }}" method="POST" class="d-inline"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.cancel_offer') }}"
                                      data-confirm-message="{{ __('messages.confirm_cancel_offer') }}"
                                      data-confirm-btn="{{ __('messages.cancel_offer') }}"
                                      data-confirm-variant="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">{{ __('messages.cancel_offer') }}</button>
                                </form>
                            @elseif($offer->status === 'accepted' && ! $offer->order && $offer->product->status === 'approved')
                                <a href="{{ route('buyer.checkout.show', ['product' => $offer->product_id, 'offer_id' => $offer->id]) }}" class="btn btn-sm btn-success rounded-pill">
                                    <i class="bi bi-bag-check me-1"></i>{{ __('messages.checkout_offer') }}
                                </a>
                                <form action="{{ route('buyer.offers.destroy', $offer) }}" method="POST" class="d-inline"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.cancel_offer') }}"
                                      data-confirm-message="{{ __('messages.confirm_cancel_offer') }}"
                                      data-confirm-btn="{{ __('messages.cancel_offer') }}"
                                      data-confirm-variant="danger">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">{{ __('messages.cancel_offer') }}</button>
                                </form>
                            @elseif($offer->order)
                                <a href="{{ route('buyer.orders.show', $offer->order) }}" class="btn btn-sm btn-outline-primary rounded-pill">
                                    {{ __('messages.order_detail') }}
                                </a>
                            @else
                                <span class="text-muted small">—</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $offers->links() }}</div>
@endsection
