@extends('layouts.app')

@section('title', __('messages.incoming_offers'))

@section('content')
<h4 class="fw-bold mb-3">{{ __('messages.incoming_offers') }}</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.buyer') }}</th>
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
                            <div class="fw-semibold">{{ $offer->product->title }}</div>
                            @if($offer->message)
                                <div class="small text-muted">"{{ $offer->message }}"</div>
                            @endif
                        </td>
                        <td>{{ $offer->buyer->name }}</td>
                        <td>{{ $offer->product->formattedPrice() }}</td>
                        <td class="fw-bold text-success">{{ $offer->formattedPrice() }}</td>
                        <td><span class="badge {{ $offer->statusBadgeClass() }}">{{ __('messages.offer_status_' . $offer->status) }}</span></td>
                        <td class="text-end">
                            @if($offer->status === 'pending' && $offer->product->status === 'approved')
                                <form action="{{ route('seller.offers.accept', $offer) }}" method="POST" class="d-inline"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.accept_offer') }}"
                                      data-confirm-message="{{ __('messages.confirm_accept_offer') }}"
                                      data-confirm-btn="{{ __('messages.accept_offer') }}"
                                      data-confirm-variant="success">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill">{{ __('messages.accept_offer') }}</button>
                                </form>
                                <form action="{{ route('seller.offers.reject', $offer) }}" method="POST" class="d-inline"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.reject_offer') }}"
                                      data-confirm-message="{{ __('messages.confirm_reject_offer') }}"
                                      data-confirm-btn="{{ __('messages.reject_offer') }}"
                                      data-confirm-variant="danger">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">{{ __('messages.reject_offer') }}</button>
                                </form>
                            @elseif($offer->status === 'accepted' && ! $offer->order)
                                <form action="{{ route('seller.offers.revoke', $offer) }}" method="POST" class="d-inline"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.revoke_offer') }}"
                                      data-confirm-message="{{ __('messages.confirm_revoke_offer') }}"
                                      data-confirm-btn="{{ __('messages.revoke_offer') }}"
                                      data-confirm-variant="danger"
                                      data-confirm-check="true">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill">{{ __('messages.revoke_offer') }}</button>
                                </form>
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

<div class="mt-3">{{ $offers->links() }}</div>
@endsection
