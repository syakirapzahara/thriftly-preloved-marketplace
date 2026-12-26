@extends('layouts.app')

@section('title', __('messages.my_reviews'))

@section('content')
<a href="{{ route('member.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<h4 class="fw-bold mb-3">{{ __('messages.my_reviews') }}</h4>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.rating') }}</th>
                    <th>{{ __('messages.comment') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reviews as $review)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $review->product->title }}</div>
                            <small class="text-muted"><code>{{ $review->order->order_code }}</code></small>
                        </td>
                        <td><span class="badge badge-soft-warning">{{ $review->rating }} / 5</span></td>
                        <td class="small text-secondary">{{ $review->comment }}</td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('buyer.reviews.edit', $review) }}" class="btn btn-sm btn-outline-secondary me-1">{{ __('messages.edit') }}</a>
                            <form action="{{ route('buyer.reviews.destroy', $review) }}" method="POST" class="d-inline"
                                  data-confirm="true"
                                  data-confirm-title="{{ __('messages.delete') }}"
                                  data-confirm-message="{{ __('messages.confirm_delete_review') }}"
                                  data-confirm-btn="{{ __('messages.delete') }}"
                                  data-confirm-variant="danger"
                                  data-confirm-check="true">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger">{{ __('messages.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
