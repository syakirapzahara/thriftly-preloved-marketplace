@extends('layouts.app')

@section('title', __('messages.dashboard') . ' — Admin')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0">{{ __('messages.dashboard') }} — {{ __('messages.role_admin') }}</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success">+ {{ __('messages.add_category') }}</a>
</div>

<div class="row g-3 mb-4">
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.pending_curation') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['pending_curation'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.pending_payments') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['pending_payments'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.total_products') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['total_products'] }}</div>
            </div>
        </div>
    </div>
    <div class="col-6 col-md-3">
        <div class="card stat-card shadow-sm">
            <div class="card-body">
                <div class="text-muted small">{{ __('messages.total_categories') }}</div>
                <div class="fs-3 fw-bold">{{ $stats['total_categories'] }}</div>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.pending_curation') }}</strong>
                <a href="{{ route('admin.curation.index') }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.product') }}</th>
                            <th>{{ __('messages.seller') }}</th>
                            <th>{{ __('messages.grade') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPendingProducts as $p)
                            <tr>
                                <td>{{ $p->title }}</td>
                                <td>{{ $p->seller->name }}</td>
                                <td><span class="badge {{ $p->gradeBadgeClass() }}">{{ __('messages.grade_short_' . $p->condition_grade) }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <strong>{{ __('messages.pending_payments') }}</strong>
                <a href="{{ route('admin.payments.index') }}" class="btn btn-sm btn-outline-success">{{ __('messages.view_detail') }}</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>{{ __('messages.order_code') }}</th>
                            <th>{{ __('messages.buyer') }}</th>
                            <th>{{ __('messages.total_payment') }}</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($recentPayments as $o)
                            <tr>
                                <td><code>{{ $o->order_code }}</code></td>
                                <td>{{ $o->buyer->name }}</td>
                                <td>{{ $o->formattedPrice() }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="3" class="text-center text-muted py-3">{{ __('messages.no_data') }}</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
