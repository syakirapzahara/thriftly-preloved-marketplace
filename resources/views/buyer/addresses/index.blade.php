@extends('layouts.app')

@section('title', __('messages.my_addresses'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ __('messages.my_addresses') }}</h4>
    <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-success">+ {{ __('messages.add_address') }}</a>
</div>

<div class="row g-3">
    @forelse($addresses as $address)
        <div class="col-md-6">
            <div class="card shadow-sm h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $address->recipient_name }}</h6>
                            <small class="text-muted">{{ $address->phone }}</small>
                        </div>
                        @if($address->is_default)
                            <span class="badge bg-success">{{ __('messages.default_badge') }}</span>
                        @endif
                    </div>
                    <p class="mb-3 small">
                        {{ $address->address_line }}<br>
                        {{ $address->city }}, {{ $address->postal_code }}
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('buyer.addresses.edit', $address) }}" class="btn btn-sm btn-outline-warning">{{ __('messages.edit') }}</a>
                        <form action="{{ route('buyer.addresses.destroy', $address) }}" method="POST"
                              data-confirm="true"
                              data-confirm-title="{{ __('messages.delete') }}"
                              data-confirm-message="{{ __('messages.confirm_delete_address') }}"
                              data-confirm-btn="{{ __('messages.delete') }}"
                              data-confirm-variant="danger">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12">
            <div class="alert alert-light border text-center text-muted">{{ __('messages.no_addresses') }}</div>
        </div>
    @endforelse
</div>
@endsection
