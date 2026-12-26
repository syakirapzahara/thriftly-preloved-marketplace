@extends('layouts.app')

@section('title', __('messages.edit_product'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-9">
        <a href="{{ route('seller.products.index') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.my_products') }}
        </a>
        <div class="card">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold"><i class="bi bi-pencil-square text-success me-2"></i>{{ __('messages.edit_product') }}</h5>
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
                                    <span id="gradeCHint" class="badge bg-warning text-dark ms-1 d-none">{{ __('messages.grade_c_required_badge') }}</span>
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
                                <div class="fw-semibold small mb-1"><i class="bi bi-images text-success me-1"></i>{{ __('messages.image') }}</div>
                                <div class="text-muted mb-2" style="font-size: 0.75rem;">{{ __('messages.multi_image_hint') }}</div>

                                <div class="product-img-wrap rounded border mb-2">
                                    <img id="livePreview" src="{{ $product->imageUrl() }}" alt="{{ $product->title }}">
                                </div>

                                @if($product->images->isNotEmpty())
                                    <div class="small fw-semibold text-muted mb-1">{{ __('messages.existing_photos') }}</div>
                                    <div class="d-flex flex-wrap gap-2 mb-3">
                                        @foreach($product->images as $img)
                                            <div class="text-center border rounded p-1 bg-white">
                                                <img src="{{ $img->url() }}" alt="Photo" class="gallery-thumb d-block mb-1"
                                                     onclick="document.getElementById('livePreview').src='{{ $img->url() }}'">
                                                <label class="small text-danger d-flex align-items-center justify-content-center gap-1" style="font-size: 0.7rem; cursor: pointer;">
                                                    <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" class="form-check-input m-0">
                                                    {{ __('messages.delete') }}
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                @endif

                                <div id="multiPreviewGrid" class="d-flex flex-wrap gap-2 mb-3"></div>

                                <input type="file" name="images[]" id="images" accept="image/*" multiple class="d-none">
                                <input type="file" id="imagePicker" accept="image/*" multiple class="d-none">

                                <div class="mb-3">
                                    <button type="button" id="addPhotoBtn" class="btn btn-sm btn-outline-success w-100 rounded-pill fw-semibold">
                                        <i class="bi bi-plus-circle me-1"></i>{{ __('messages.add_photo_edit_btn') }} (<span id="photoCounter">0</span> {{ __('messages.new_photos_max_suffix') }})
                                    </button>
                                    @error('images')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                    @error('images.*')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>

                                <div class="mb-0">
                                    <label for="image_url" class="form-label small">{{ __('messages.image_url') }}</label>
                                    <input type="url" name="image_url" id="image_url" value="{{ old('image_url') }}"
                                           placeholder="https://images.unsplash.com/photo-..."
                                           class="form-control form-control-sm @error('image_url') is-invalid @enderror">
                                    @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="bi bi-check-lg me-1"></i>{{ __('messages.update') }}
                        </button>
                        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary px-4">{{ __('messages.cancel') }}</a>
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
const multiGrid = document.getElementById('multiPreviewGrid');
const realInput = document.getElementById('images');
const picker = document.getElementById('imagePicker');
const addPhotoBtn = document.getElementById('addPhotoBtn');
const photoCounter = document.getElementById('photoCounter');

let selectedFiles = [];

function syncFilesAndRender() {
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    realInput.files = dt.files;

    photoCounter.textContent = selectedFiles.length;
    addPhotoBtn.disabled = selectedFiles.length >= 5;
    multiGrid.innerHTML = '';

    selectedFiles.forEach((file, idx) => {
        const url = URL.createObjectURL(file);
        if (idx === 0) preview.src = url;

        const wrap = document.createElement('div');
        wrap.className = 'position-relative';

        const img = document.createElement('img');
        img.src = url;
        img.className = 'gallery-thumb';
        img.onclick = () => { preview.src = url; };
        wrap.appendChild(img);

        const rm = document.createElement('button');
        rm.type = 'button';
        rm.className = 'btn btn-danger btn-sm p-0 position-absolute top-0 end-0 rounded-circle d-flex align-items-center justify-content-center';
        rm.style.cssText = 'width:18px;height:18px;font-size:0.65rem;line-height:1;';
        rm.innerHTML = '&times;';
        rm.onclick = () => {
            selectedFiles.splice(idx, 1);
            syncFilesAndRender();
        };
        wrap.appendChild(rm);

        multiGrid.appendChild(wrap);
    });
}

addPhotoBtn.addEventListener('click', () => picker.click());
picker.addEventListener('change', function (e) {
    const incoming = Array.from(e.target.files);
    for (const file of incoming) {
        if (selectedFiles.length >= 5) break;
        selectedFiles.push(file);
    }
    picker.value = '';
    syncFilesAndRender();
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
