@extends('layouts.app')

@section('title', __('messages.categories'))

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="mb-0">{{ __('messages.categories') }}</h4>
    <a href="{{ route('admin.categories.create') }}" class="btn btn-sm btn-success">+ {{ __('messages.add_category') }}</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead class="table-light">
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
                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $category->name_id }}</td>
                        <td>{{ $category->name_en }}</td>
                        <td><span class="badge bg-light text-dark border">{{ $category->products_count }}</span></td>
                        <td class="text-end">
                            <a href="{{ route('admin.categories.edit', $category) }}" class="btn btn-sm btn-outline-warning">{{ __('messages.edit') }}</a>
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
                    <tr><td colspan="5" class="text-center text-muted py-4">{{ __('messages.no_data') }}</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-3">{{ $categories->links() }}</div>
@endsection
