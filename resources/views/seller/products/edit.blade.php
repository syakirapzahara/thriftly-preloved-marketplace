@extends('layouts.app')

@section('title', __('messages.edit_product'))

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h5 class="mb-0">{{ __('messages.edit_product') }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label for="title" class="form-label">{{ __('messages.product_title') }}</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $product->title) }}"
                               class="form-control @error('title') is-invalid @enderror" required>
                        @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="category_id" class="form-label">{{ __('messages.category') }}</label>
                            <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                @foreach($categories as $cat)
                                    <option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                        {{ $cat->localized_name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="condition_grade" class="form-label">{{ __('messages.grade') }}</label>
                            <select name="condition_grade" id="condition_grade" class="form-select @error('condition_grade') is-invalid @enderror" required>
                                <option value="A" {{ old('condition_grade', $product->condition_grade) === 'A' ? 'selected' : '' }}>{{ __('messages.grade_A') }}</option>
                                <option value="B" {{ old('condition_grade', $product->condition_grade) === 'B' ? 'selected' : '' }}>{{ __('messages.grade_B') }}</option>
                                <option value="C" {{ old('condition_grade', $product->condition_grade) === 'C' ? 'selected' : '' }}>{{ __('messages.grade_C') }}</option>
                            </select>
                            @error('condition_grade')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <label for="brand" class="form-label">{{ __('messages.brand') }}</label>
                            <input type="text" name="brand" id="brand" value="{{ old('brand', $product->brand) }}"
                                   class="form-control @error('brand') is-invalid @enderror" required>
                            @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="size" class="form-label">{{ __('messages.size') }}</label>
                            <input type="text" name="size" id="size" value="{{ old('size', $product->size) }}"
                                   class="form-control @error('size') is-invalid @enderror" required>
                            @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="col-md-4 mb-3">
                            <label for="price" class="form-label">{{ __('messages.price') }}</label>
                            <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" min="1000"
                                   class="form-control @error('price') is-invalid @enderror" required>
                            @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="defect_notes" class="form-label">{{ __('messages.defect_notes') }}</label>
                        <textarea name="defect_notes" id="defect_notes" rows="2"
                                  class="form-control @error('defect_notes') is-invalid @enderror">{{ old('defect_notes', $product->defect_notes) }}</textarea>
                        @error('defect_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">{{ __('messages.description') }}</label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="image" class="form-label">{{ __('messages.image') }} (JPG/PNG/WEBP, max 2MB)</label>
                        <div class="mb-2">
                            <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}" style="max-height: 120px;" class="rounded border">
                        </div>
                        <input type="file" name="image" id="image" accept="image/*"
                               class="form-control @error('image') is-invalid @enderror">
                        @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="mb-3">
                        <label for="image_url" class="form-label">{{ __('messages.image_url') }}</label>
                        <input type="url" name="image_url" id="image_url"
                               value="{{ old('image_url', str_starts_with((string) $product->image, 'http') ? $product->image : '') }}"
                               placeholder="https://images.unsplash.com/photo-..."
                               class="form-control @error('image_url') is-invalid @enderror">
                        @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success">{{ __('messages.update') }}</button>
                        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
