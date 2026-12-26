@extends('layouts.app')

@section('title', __('messages.my_reviews'))

@section('content')
<h4 class="mb-3">{{ __('messages.my_reviews') }}</h4>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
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
                        <td><span class="badge bg-warning text-dark">{{ $review->rating }} / 5</span></td>
                        <td>{{ $review->comment }}</td>
                        <td class="text-end">
                            <a href="{{ route('buyer.reviews.edit', $review) }}" class="btn btn-sm btn-outline-warning">{{ __('messages.edit') }}</a>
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
                    <tr><td colspan="4" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $reviews->links() }}</div>
@endsection
