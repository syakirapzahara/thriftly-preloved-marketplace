@extends('layouts.app')

@section('title', __('messages.my_addresses'))

@section('content')
<a href="{{ route('member.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.my_addresses') }}</h4>
    <a href="{{ route('buyer.addresses.create') }}" class="btn btn-sm btn-success px-3">
        <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_address') }}
    </a>
</div>

<div class="row g-3">
    @forelse($addresses as $address)
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-2">
                        <div>
                            <h6 class="mb-0 fw-bold">{{ $address->recipient_name }}</h6>
                            <small class="text-muted">{{ $address->phone }}</small>
                        </div>
                        @if($address->is_default)
                            <span class="badge badge-soft-success">{{ __('messages.default_badge') }}</span>
                        @endif
                    </div>
                    <p class="mb-3 small text-secondary">
                        {{ $address->address_line }}<br>
                        {{ $address->city }}, {{ $address->postal_code }}
                    </p>
                    <div class="d-flex gap-2">
                        <a href="{{ route('buyer.addresses.edit', $address) }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.edit') }}</a>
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
            <div class="card text-center py-4 text-muted small">{{ __('messages.no_addresses') }}</div>
        </div>
    @endforelse
</div>
@endsection
