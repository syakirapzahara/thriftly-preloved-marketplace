@extends('layouts.app')

@section('title', __('messages.edit_category'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <a href="{{ route('admin.categories.index') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.categories') }}
        </a>
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold">{{ __('messages.edit_category') }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('admin.categories.update', $category) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="name_id" class="form-label">{{ __('messages.category_name_id') }}</label>
                        <input type="text" name="name_id" id="name_id" value="{{ old('name_id', $category->name_id) }}"
                               class="form-control @error('name_id') is-invalid @enderror" required>
                        @error('name_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="name_en" class="form-label">{{ __('messages.category_name_en') }}</label>
                        <input type="text" name="name_en" id="name_en" value="{{ old('name_en', $category->name_en) }}"
                               class="form-control @error('name_en') is-invalid @enderror" required>
                        @error('name_en')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">{{ __('messages.description') }}</label>
                        <textarea name="description" id="description" rows="3"
                                  class="form-control @error('description') is-invalid @enderror">{{ old('description', $category->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">{{ __('messages.update') }}</button>
                        <a href="{{ route('admin.categories.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
