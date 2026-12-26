@extends('layouts.app')

@section('title', __('messages.write_review'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <a href="{{ route('buyer.orders.show', $order) }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.order_detail') }}
        </a>
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-star text-warning me-2"></i>{{ __('messages.write_review') }}</h5>
            </div>
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-3 p-3 border rounded" style="background-color: var(--thriftly-surface-subtle);">
                    <img src="{{ $order->product->imageUrl() }}" alt="{{ $order->product->title }}" style="width: 52px; height: 52px; object-fit: cover;" class="rounded border">
                    <div>
                        <div class="fw-semibold small">{{ $order->product->title }}</div>
                        <small class="text-muted">{{ __('messages.order_code') }}: <code>{{ $order->order_code }}</code></small>
                    </div>
                </div>

                <form action="{{ route('buyer.reviews.store', $order) }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        @php $selectedRating = (int) old('rating', 5); @endphp
                        <div class="d-flex align-items-center justify-content-between mb-1">
                            <label class="form-label fw-semibold mb-0">{{ __('messages.rating') }}</label>
                            <span id="ratingValueBadge" class="badge badge-soft-warning">{{ $selectedRating }} / 5</span>
                        </div>
                        <div class="star-picker d-flex gap-1" id="starPicker">
                            @for($i = 1; $i <= 5; $i++)
                                <input type="radio" class="btn-check" name="rating" id="star_{{ $i }}" value="{{ $i }}" {{ $selectedRating === $i ? 'checked' : '' }} required>
                                <label for="star_{{ $i }}" data-star="{{ $i }}" class="{{ $i <= $selectedRating ? 'active' : '' }}">
                                    <i class="bi bi-star-fill"></i>
                                </label>
                            @endfor
                        </div>
                        @error('rating')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="comment" class="form-label fw-semibold">{{ __('messages.comment') }}</label>
                        <textarea name="comment" id="comment" rows="4"
                                  class="form-control @error('comment') is-invalid @enderror" required>{{ old('comment') }}</textarea>
                        @error('comment')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">{{ __('messages.save') }}</button>
                        <a href="{{ route('buyer.orders.show', $order) }}" class="btn btn-outline-secondary px-4">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const pickerLabels = document.querySelectorAll('#starPicker label');
const badge = document.getElementById('ratingValueBadge');
let currentRating = {{ $selectedRating }};

function paintStars(val) {
    pickerLabels.forEach(l => l.classList.toggle('active', parseInt(l.dataset.star, 10) <= val));
    if (badge) badge.textContent = val + ' / 5';
}

pickerLabels.forEach(label => {
    label.addEventListener('mouseenter', () => paintStars(parseInt(label.dataset.star, 10)));
    label.addEventListener('click', () => {
        currentRating = parseInt(label.dataset.star, 10);
        paintStars(currentRating);
    });
});
document.getElementById('starPicker')?.addEventListener('mouseleave', () => paintStars(currentRating));
</script>
@endpush
