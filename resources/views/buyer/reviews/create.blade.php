@extends('layouts.app')

@section('title', __('messages.write_review'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">{{ __('messages.write_review') }}</h5>
            </div>
            <div class="card-body">
                <div class="mb-3 p-3 bg-light rounded">
                    <div class="fw-semibold">{{ $order->product->title }}</div>
                    <small class="text-muted">{{ __('messages.order_code') }}: <code>{{ $order->order_code }}</code></small>
                </div>

                <form action="{{ route('buyer.reviews.store', $order) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="rating" class="form-label">{{ __('messages.rating') }}</label>
                        <select name="rating" id="rating" class="form-select @error('rating') is-invalid @enderror" required>
                            @for($i = 5; $i >= 1; $i--)
                                <option value="{{ $i }}" {{ old('rating', 5) == $i ? 'selected' : '' }}>{{ $i }} ★</option>
                            @endfor
                        </select>
                        @error('rating')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label">{{ __('messages.comment') }}</label>
                        <textarea name="comment" id="comment" rows="4"
                                  class="form-control @error('comment') is-invalid @enderror" required>{{ old('comment') }}</textarea>
                        @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">{{ __('messages.save') }}</button>
                        <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
