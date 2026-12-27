@extends('layouts.app')

@section('title', __('messages.edit_product'))

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <a href="{{ route('seller.products.index') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.my_products') }}
        </a>

        <div class="mb-3">
            <h1 class="page-title mb-1">{{ __('messages.edit_product') }}</h1>
            <p class="text-muted small mb-0">{{ $product->title }}</p>
        </div>

        <form action="{{ route('seller.products.update', $product) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <div class="row g-4">
                <div class="col-lg-7">
                    <div class="card">
                        <div class="card-body p-4">
                            <div class="mb-3">
                                <label for="title" class="form-label fw-semibold">{{ __('messages.product_title') }}</label>
                                <input type="text" name="title" id="title" value="{{ old('title', $product->title) }}"
                                       class="form-control @error('title') is-invalid @enderror" required>
                                @error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="category_id" class="form-label fw-semibold">{{ __('messages.category') }}</label>
                                    <select name="category_id" id="category_id" class="form-select @error('category_id') is-invalid @enderror" required>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}" data-slug="{{ $cat->slug }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>
                                                {{ $cat->localized_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="price_display" class="form-label fw-semibold">{{ __('messages.price') }}</label>
                                    @php $rawPrice = old('price', $product->price); @endphp
                                    <div class="input-group">
                                        <span class="input-group-text bg-light fw-semibold">Rp</span>
                                        <input type="text" id="price_display" inputmode="numeric" autocomplete="off"
                                               value="{{ $rawPrice ? number_format((int) preg_replace('/[^0-9]/', '', (string) $rawPrice), 0, ',', '.') : '' }}"
                                               class="form-control fw-semibold @error('price') is-invalid @enderror" required>
                                        <input type="hidden" name="price" id="price" value="{{ $rawPrice }}">
                                    </div>
                                    @error('price')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label for="brand" class="form-label fw-semibold">
                                        {{ __('messages.brand') }}
                                        <span class="text-muted fw-normal">({{ __('messages.optional_label') }})</span>
                                    </label>
                                    <input type="text" name="brand" id="brand" value="{{ old('brand', $product->brand) }}"
                                           class="form-control @error('brand') is-invalid @enderror">
                                    @error('brand')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="size" class="form-label fw-semibold">
                                        {{ __('messages.size') }}
                                        <span class="text-muted fw-normal">({{ __('messages.optional_label') }})</span>
                                    </label>
                                    <input type="text" name="size" id="size" value="{{ old('size', $product->size) }}"
                                           class="form-control @error('size') is-invalid @enderror">
                                    <div id="sizeChips" class="d-flex flex-wrap gap-1 mt-2"></div>
                                    @error('size')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>

                            {{-- Interactive Condition Grade Cards --}}
                            <div class="mb-3">
                                <label class="form-label fw-semibold d-block">{{ __('messages.grade') }}</label>
                                @php $selectedGrade = old('condition_grade', $product->condition_grade); @endphp
                                <div class="row g-2">
                                    @foreach([
                                        ['val' => 'A', 'dot' => '#2f7d4f', 'title' => __('messages.grade_short_A'), 'desc' => __('messages.grade_A_desc')],
                                        ['val' => 'B', 'dot' => '#3b6fb6', 'title' => __('messages.grade_short_B'), 'desc' => __('messages.grade_B_desc')],
                                        ['val' => 'C', 'dot' => '#c27a1a', 'title' => __('messages.grade_short_C'), 'desc' => __('messages.grade_C_desc')],
                                    ] as $g)
                                        <div class="col-md-4">
                                            <label class="grade-radio-card {{ $selectedGrade === $g['val'] ? 'is-selected' : '' }}" for="grade_{{ $g['val'] }}">
                                                <input type="radio" name="condition_grade" id="grade_{{ $g['val'] }}" value="{{ $g['val'] }}"
                                                       class="d-none" {{ $selectedGrade === $g['val'] ? 'checked' : '' }} required>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <span style="width: 8px; height: 8px; border-radius: 50%; background: {{ $g['dot'] }}; display: inline-block;"></span>
                                                    <strong class="small">{{ $g['title'] }}</strong>
                                                </div>
                                                <div class="text-muted" style="font-size: 0.72rem; line-height: 1.35;">{{ $g['desc'] }}</div>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('condition_grade')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-3">
                                <label for="defect_notes" class="form-label fw-semibold">
                                    {{ __('messages.defect_notes') }}
                                    <span id="gradeCHint" class="badge badge-soft-warning ms-1 d-none">{{ __('messages.grade_c_required_badge') }}</span>
                                </label>
                                <textarea name="defect_notes" id="defect_notes" rows="2"
                                          class="form-control @error('defect_notes') is-invalid @enderror">{{ old('defect_notes', $product->defect_notes) }}</textarea>
                                @error('defect_notes')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="mb-0">
                                <label for="description" class="form-label fw-semibold">{{ __('messages.description') }}</label>
                                <textarea name="description" id="description" rows="4"
                                          class="form-control @error('description') is-invalid @enderror" required>{{ old('description', $product->description) }}</textarea>
                                @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-5">
                    <div class="card mb-3">
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <span class="fw-semibold small"><i class="bi bi-images text-success me-1"></i>{{ __('messages.image') }}</span>
                                <span class="badge badge-soft-neutral"><span id="photoCounter">0</span> {{ __('messages.new_photos_max_suffix') }}</span>
                            </div>

                            <div class="product-img-wrap rounded border mb-3">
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

                            <div id="uploadDropzone" class="upload-dropzone mb-2">
                                <i class="bi bi-cloud-arrow-up fs-4 text-success d-block mb-1"></i>
                                <div class="fw-semibold small text-dark">{{ __('messages.dropzone_title') }}</div>
                                <div class="text-muted" style="font-size: 0.72rem;">{{ __('messages.dropzone_sub') }}</div>
                            </div>
                            @error('images')<div class="text-danger small mb-2">{{ $message }}</div>@enderror
                            @error('images.*')<div class="text-danger small mb-2">{{ $message }}</div>@enderror

                            <div class="mt-2">
                                <a class="small text-muted text-decoration-none" data-bs-toggle="collapse" href="#externalUrlCollapse" role="button">
                                    <i class="bi bi-link-45deg me-1"></i>{{ __('messages.paste_image_url_toggle') }}
                                </a>
                                <div class="collapse {{ old('image_url') ? 'show' : '' }} mt-2" id="externalUrlCollapse">
                                    <input type="url" name="image_url" id="image_url" value="{{ old('image_url') }}"
                                           placeholder="https://images.unsplash.com/photo-..."
                                           class="form-control form-control-sm @error('image_url') is-invalid @enderror">
                                    @error('image_url')<div class="invalid-feedback">{{ $message }}</div>@enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-success py-2 fw-semibold">
                            <i class="bi bi-check-lg me-1"></i>{{ __('messages.update') }}
                        </button>
                        <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary py-2">{{ __('messages.cancel') }}</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const priceDisplay = document.getElementById('price_display');
const priceHidden = document.getElementById('price');
function syncRupiah() {
    const raw = priceDisplay.value.replace(/[^0-9]/g, '');
    priceHidden.value = raw;
    priceDisplay.value = raw ? parseInt(raw, 10).toLocaleString('id-ID') : '';
}
priceDisplay.addEventListener('input', syncRupiah);
syncRupiah();

const categorySelect = document.getElementById('category_id');
const sizeInput = document.getElementById('size');
const sizeChips = document.getElementById('sizeChips');
const sizePresets = {
    'jaket-outerwear': { placeholder: 'S / M / L / XL', chips: ['S', 'M', 'L', 'XL', 'All Size'] },
    'atasan-kemeja': { placeholder: 'S / M / L / XL', chips: ['S', 'M', 'L', 'XL', 'All Size'] },
    'sepatu-sneakers': { placeholder: '39 / 40 / 41 / 42 / 43', chips: ['38', '39', '40', '41', '42', '43'] },
    'tas-ransel': { placeholder: 'Mini / Medium / 16L', chips: ['Mini', 'Medium', 'Large', '16L'] },
    'elektronik': { placeholder: '14 inch / 256GB (opsional)', chips: [] },
    'buku-hobi': { placeholder: 'Paperback / Hardcover (opsional)', chips: [] },
};
function syncCategorySize() {
    const opt = categorySelect.options[categorySelect.selectedIndex];
    const slug = opt ? (opt.dataset.slug || '') : '';
    const preset = sizePresets[slug] || { placeholder: 'M / L / 42 / 14 inch (opsional)', chips: [] };
    sizeInput.placeholder = preset.placeholder;
    sizeChips.innerHTML = '';
    preset.chips.forEach(val => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'btn btn-sm btn-outline-secondary py-0 px-2';
        btn.style.fontSize = '0.72rem';
        btn.textContent = val;
        btn.onclick = () => { sizeInput.value = val; };
        sizeChips.appendChild(btn);
    });
}
categorySelect.addEventListener('change', syncCategorySize);
syncCategorySize();

const gradeRadios = document.querySelectorAll('input[name="condition_grade"]');
const defectInput = document.getElementById('defect_notes');
const gradeCHint = document.getElementById('gradeCHint');
function syncGradeC() {
    let current = 'A';
    gradeRadios.forEach(r => {
        r.closest('.grade-radio-card')?.classList.toggle('is-selected', r.checked);
        if (r.checked) current = r.value;
    });
    const isC = current === 'C';
    defectInput.required = isC;
    gradeCHint.classList.toggle('d-none', !isC);
}
gradeRadios.forEach(r => r.addEventListener('change', syncGradeC));
syncGradeC();

const preview = document.getElementById('livePreview');
const multiGrid = document.getElementById('multiPreviewGrid');
const realInput = document.getElementById('images');
const picker = document.getElementById('imagePicker');
const dropzone = document.getElementById('uploadDropzone');
const photoCounter = document.getElementById('photoCounter');
let selectedFiles = [];

function syncFilesAndRender() {
    const dt = new DataTransfer();
    selectedFiles.forEach(file => dt.items.add(file));
    realInput.files = dt.files;

    photoCounter.textContent = selectedFiles.length;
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

function appendIncoming(fileList) {
    for (const file of Array.from(fileList)) {
        if (selectedFiles.length >= 5) break;
        if (file.type.startsWith('image/')) selectedFiles.push(file);
    }
    syncFilesAndRender();
}

dropzone.addEventListener('click', () => { if (selectedFiles.length < 5) picker.click(); });
dropzone.addEventListener('dragover', e => { e.preventDefault(); dropzone.classList.add('is-dragover'); });
dropzone.addEventListener('dragleave', () => dropzone.classList.remove('is-dragover'));
dropzone.addEventListener('drop', e => {
    e.preventDefault();
    dropzone.classList.remove('is-dragover');
    if (e.dataTransfer?.files) appendIncoming(e.dataTransfer.files);
});
picker.addEventListener('change', e => { appendIncoming(e.target.files); picker.value = ''; });
document.getElementById('image_url')?.addEventListener('input', e => {
    if (e.target.value.startsWith('http')) preview.src = e.target.value;
});
</script>
@endpush
