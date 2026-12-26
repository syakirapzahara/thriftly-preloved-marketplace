@extends('layouts.app')

@section('title', __('messages.curation'))

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.curation') }}</h4>
    <div class="d-flex flex-wrap gap-1">
        @foreach(['pending', 'approved', 'rejected', 'reserved', 'sold'] as $st)
            <a href="{{ route('admin.curation.index', ['status' => $st]) }}"
               class="btn btn-sm rounded-pill {{ $status === $st ? 'btn-success' : 'btn-outline-secondary' }}">
                {{ __('messages.status_' . $st) }}
                <span class="badge {{ $status === $st ? 'bg-white text-success' : 'bg-secondary' }} ms-1">{{ $counts[$st] ?? 0 }}</span>
            </a>
        @endforeach
    </div>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
                <tr>
                    <th>{{ __('messages.product') }}</th>
                    <th>{{ __('messages.seller') }}</th>
                    <th>{{ __('messages.grade') }}</th>
                    <th>{{ __('messages.price') }}</th>
                    <th>{{ __('messages.status') }}</th>
                    <th>{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="width: 48px; height: 48px; object-fit: cover;" class="rounded border flex-shrink-0">
                                <div>
                                    <div class="fw-semibold">{{ $product->title }}</div>
                                    <div class="small text-muted">{{ $product->brand }} · {{ $product->size }} · {{ $product->category->localized_name }}</div>
                                    @if($product->defect_notes)
                                        <div class="small text-danger">Minus: {{ $product->defect_notes }}</div>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td>{{ $product->seller->name }}</td>
                        <td><span class="badge {{ $product->gradeBadgeClass() }}">{{ __('messages.grade_short_' . $product->condition_grade) }}</span></td>
                        <td class="fw-semibold text-success">{{ $product->formattedPrice() }}</td>
                        <td>
                            <span class="badge {{ $product->statusBadgeClass() }}">{{ __('messages.status_' . $product->status) }}</span>
                            @if($product->curation_note)
                                <div class="small text-muted mt-1">{{ $product->curation_note }}</div>
                            @endif
                        </td>
                        <td style="min-width: 240px;">
                            @if(in_array($product->status, ['pending', 'rejected']))
                                <form action="{{ route('admin.curation.approve', $product) }}" method="POST" class="mb-2"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.approve') }} {{ __('messages.product') }}"
                                      data-confirm-message="{{ __('messages.confirm_approve_curation') }}"
                                      data-confirm-btn="{{ __('messages.approve') }}"
                                      data-confirm-variant="success">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="curation_note" class="form-control" placeholder="{{ __('messages.curation_note') }}">
                                        <button type="submit" class="btn btn-success">{{ __('messages.approve') }}</button>
                                    </div>
                                </form>
                            @endif
                            @if(in_array($product->status, ['pending', 'approved']))
                                <form action="{{ route('admin.curation.reject', $product) }}" method="POST"
                                      data-confirm="true"
                                      data-confirm-title="{{ __('messages.reject') }} {{ __('messages.product') }}"
                                      data-confirm-message="{{ __('messages.confirm_reject_curation') }}"
                                      data-confirm-btn="{{ __('messages.reject') }}"
                                      data-confirm-variant="danger"
                                      data-confirm-check="true">
                                    @csrf
                                    <div class="input-group input-group-sm">
                                        <input type="text" name="curation_note" class="form-control" placeholder="{{ __('messages.curation_note') }}" required>
                                        <button type="submit" class="btn btn-outline-danger">{{ __('messages.reject') }}</button>
                                    </div>
                                </form>
                            @endif
                            @if(in_array($product->status, ['reserved', 'sold']))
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

<div class="mt-3">{{ $products->links() }}</div>
@endsection
