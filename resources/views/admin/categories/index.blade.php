@extends('layouts.app')

@section('title', __('messages.categories'))

@section('content')
<a href="{{ route('admin.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.categories') }}</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success px-3">
        <i class="bi bi-plus-lg me-1"></i>{{ __('messages.add_category') }}
    </a>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>{{ __('messages.category_name_id') }}</th>
                    <th>{{ __('messages.category_name_en') }}</th>
                    <th>{{ __('messages.total_products') }}</th>
                    <th class="text-end">{{ __('messages.action') }}</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $category)
                    <tr>
                        <td class="text-muted small">{{ $categories->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $category->name_id }}</td>
                        <td class="text-secondary">{{ $category->name_en }}</td>
                        <td><span class="badge badge-soft-neutral">{{ $category->products_count }}</span></td>
                        <td class="text-end text-nowrap">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-secondary me-1">{{ __('messages.edit') }}</a>
                            <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" class="d-inline"
                                  data-confirm="true"
                                  data-confirm-title="{{ __('messages.delete') }} {{ __('messages.category') }}"
                                  data-confirm-message="{{ __('messages.confirm_delete_category') }}"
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
                    <tr><td colspan="5" class="text-center text-muted py-4 small">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $categories->links() }}</div>
@endsection
