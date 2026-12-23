@extends('layouts.app')

@section('title', __('messages.edit_product'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-warning me-2"></i>{{ __('messages.edit_product') }}</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="row g-4">
                        <div class="col-md-8">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">{{ __('messages.product_title') }}</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $product->title) }}"
                                       class="form-control @error('title') is-invalid @enderror" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="category_id" class="form-label fw-semibold">{{ __('messages.category') }}</label>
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
                                    <label for="condition_grade" class="form-label fw-semibold">{{ __('messages.grade') }}</label>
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
                                    <label for="brand" class="form-label fw-semibold">{{ __('messages.brand') }}</label>
                                    <input type="text" name="brand" id="brand" value="{{ old('brand', $product->brand) }}"
                                           class="form-control @error('brand') is-invalid @enderror" required>
                                    @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="size" class="form-label fw-semibold">{{ __('messages.size') }}</label>
                                    <input type="text" name="size" id="size" value="{{ old('size', $product->size) }}"
                                           class="form-control @error('size') is-invalid @enderror" required>
                                    @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                                <div class="col-md-4 mb-3">
                                    <label for="price" class="form-label fw-semibold">{{ __('messages.price') }}</label>
                                    <input type="number" name="price" id="price" value="{{ old('price', $product->price) }}" min="10000"
                                           class="form-control @error('price') is-invalid @enderror" required>
                                    @error('price')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="defect_notes" class="form-label fw-semibold">
                                    {{ __('messages.defect_notes') }}
                                    <span id="gradeCHint" class="badge bg-warning text-dark ms-1 d-none">Wajib untuk Grade C</span>
                                </label>
                                <textarea name="defect_notes" id="defect_notes" rows="2"
                                          class="form-control @error('defect_notes') is-invalid @enderror">{{ old('defect_notes', $product->defect_notes) }}</textarea>
                                @error('defect_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="description" class="form-label fw-semibold">{{ __('messages.description') }}</label>
                                <textarea name="description" id="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="p-3 bg-light rounded-3 border">
                                <div class="fw-semibold small mb-2"><i class="bi bi-image text-success me-1"></i>{{ __('messages.image') }}</div>
                                <div class="product-img-wrap rounded border mb-3">
                                    <img id="livePreview" src="{{ $product->imageUrl() }}" alt="{{ $product->title }}">
                                </div>

                                <div class="mb-3">
                                    <label for="image" class="form-label small">Upload (JPG/PNG/WEBP, max 2MB)</label>
                                    <input type="file" name="image" id="image" accept="image/*"
                                           class="form-control form-control-sm @error('image') is-invalid @enderror">
                                    @error('image')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-0">
                                    <label for="image_url" class="form-label small">{{ __('messages.image_url') }}</label>
                                    <input type="url" name="image_url" id="image_url"
                                           value="{{ old('image_url', str_starts_with((string) $product->image, 'http') ? $product->image : '') }}"
                                           placeholder="https://images.unsplash.com/photo-..."
                                           class="form-control form-control-sm @error('image_url') is-invalid @enderror">
                                    @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>{{ __('messages.update') }}
                        </button>
                        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary rounded-pill px-4">{{ __('messages.cancel') }}</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const preview = document.getElementById('livePreview');
document.getElementById('image').addEventListener('change', function (e) {
    if (e.target.files[0]) preview.src = URL.createObjectURL(e.target.files[0]);
});
document.getElementById('image_url').addEventListener('input', function (e) {
    if (e.target.value.startsWith('http')) preview.src = e.target.value;
});
const gradeSelect = document.getElementById('condition_grade');
const defectInput = document.getElementById('defect_notes');
const gradeCHint = document.getElementById('gradeCHint');
function syncGradeC() {
    const isC = gradeSelect.value === 'C';
    defectInput.required = isC;
    gradeCHint.classList.toggle('d-none', !isC);
}
gradeSelect.addEventListener('change', syncGradeC);
syncGradeC();
</script>
@endpush
