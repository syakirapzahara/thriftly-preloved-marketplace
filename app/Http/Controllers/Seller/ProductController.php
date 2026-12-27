<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->products()
            ->with(['category', 'images'])
            ->latest()
            ->paginate(10);

        return view('seller.products.index', compact('products'));
    }

    public function create(): View
    {
        $categories = Category::orderBy('name_id')->get();

        return view('seller.products.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        if ($request->filled('price')) {
            $request->merge([
                'price' => preg_replace('/[^0-9]/', '', (string) $request->input('price')),
            ]);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:50'],
            'condition_grade' => ['required', 'in:A,B,C'],
            'defect_notes' => ['nullable', 'required_if:condition_grade,C', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ], [
            'defect_notes.required_if' => __('messages.grade_c_defect_required'),
        ]);

        $storedPaths = [];
        $localUploadedPaths = [];

        try {
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $path = $file->store('products', 'public');
                    $storedPaths[] = $path;
                    $localUploadedPaths[] = $path;
                }
            } elseif ($request->hasFile('image')) {
                $path = $request->file('image')->store('products', 'public');
                $storedPaths[] = $path;
                $localUploadedPaths[] = $path;
            }

            if (! empty($validated['image_url']) && count($storedPaths) < 5) {
                $storedPaths[] = $validated['image_url'];
            }

            $coverPath = $storedPaths[0] ?? null;

            DB::transaction(function () use ($request, $validated, $storedPaths, $coverPath) {
                $product = $request->user()->products()->create([
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'brand' => ! empty($validated['brand']) ? trim($validated['brand']) : null,
                    'size' => ! empty($validated['size']) ? trim($validated['size']) : null,
                    'condition_grade' => $validated['condition_grade'],
                    'defect_notes' => $validated['defect_notes'] ?? null,
                    'description' => $validated['description'],
                    'price' => $validated['price'],
                    'image' => $coverPath,
                    'status' => 'pending',
                ]);

                foreach ($storedPaths as $idx => $path) {
                    ProductImage::create([
                        'product_id' => $product->id,
                        'path' => $path,
                        'sort_order' => $idx,
                    ]);
                }
            });
        } catch (\Throwable $e) {
            foreach ($localUploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        return redirect()->route('seller.products.index')
            ->with('success', __('messages.product_created'));
    }

    public function edit(Request $request, Product $product): View|RedirectResponse
    {
        $this->authorizeOwner($request, $product);

        if (in_array($product->status, ['reserved', 'sold'], true)) {
            return redirect()->route('seller.products.index')
                ->with('error', __('messages.product_locked'));
        }

        $product->load('images');
        $categories = Category::orderBy('name_id')->get();

        return view('seller.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);

        if (in_array($product->status, ['reserved', 'sold'], true)) {
            return redirect()->route('seller.products.index')
                ->with('error', __('messages.product_locked'));
        }

        if ($request->filled('price')) {
            $request->merge([
                'price' => preg_replace('/[^0-9]/', '', (string) $request->input('price')),
            ]);
        }

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'brand' => ['nullable', 'string', 'max:80'],
            'size' => ['nullable', 'string', 'max:50'],
            'condition_grade' => ['required', 'in:A,B,C'],
            'defect_notes' => ['nullable', 'required_if:condition_grade,C', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'image_url' => ['nullable', 'url', 'max:500'],
            'remove_images' => ['nullable', 'array'],
            'remove_images.*' => ['integer'],
        ], [
            'defect_notes.required_if' => __('messages.grade_c_defect_required'),
        ]);

        // Pre-check total image cap (max 5) so extra photos are never silently dropped
        $existingCount = $product->images()->count();
        if ($existingCount === 0 && $product->image) {
            $existingCount = 1;
        }
        $removeIds = $validated['remove_images'] ?? [];
        $removingCount = ! empty($removeIds)
            ? $product->images()->whereIn('id', $removeIds)->count()
            : 0;
        $incomingCount = $request->hasFile('images')
            ? count($request->file('images'))
            : ($request->hasFile('image') ? 1 : 0);
        if (! empty($validated['image_url']) && ! $product->images()->where('path', $validated['image_url'])->exists()) {
            $incomingCount++;
        }

        if (($existingCount - $removingCount + $incomingCount) > 5) {
            return back()
                ->withInput()
                ->withErrors(['images' => __('messages.max_images_exceeded', ['max' => 5])]);
        }

        $newUploadedPaths = [];
        $filesToDeleteAfterCommit = [];

        try {
            if ($request->hasFile('images')) {
                foreach ($request->file('images') as $file) {
                    $newUploadedPaths[] = $file->store('products', 'public');
                }
            } elseif ($request->hasFile('image')) {
                $newUploadedPaths[] = $request->file('image')->store('products', 'public');
            }

            $outcome = DB::transaction(function () use ($product, $validated, $removeIds, $newUploadedPaths, &$filesToDeleteAfterCommit) {
                $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

                if (in_array($lockedProduct->status, ['reserved', 'sold'], true)) {
                    return ['locked' => true];
                }

                // Ensure legacy single cover image is tracked in product_images if gallery was empty
                if ($lockedProduct->image && ! $lockedProduct->images()->exists()) {
                    ProductImage::create([
                        'product_id' => $lockedProduct->id,
                        'path' => $lockedProduct->image,
                        'sort_order' => 0,
                    ]);
                }

                $imageChanged = false;

                if (! empty($removeIds)) {
                    $toRemove = $lockedProduct->images()->whereIn('id', $removeIds)->get();
                    foreach ($toRemove as $img) {
                        if (! str_starts_with($img->path, 'http')) {
                            $filesToDeleteAfterCommit[] = $img->path;
                        }
                        $img->delete();
                        $imageChanged = true;
                    }
                }

                $nextOrder = ((int) $lockedProduct->images()->max('sort_order')) + 1;

                foreach ($newUploadedPaths as $path) {
                    ProductImage::create([
                        'product_id' => $lockedProduct->id,
                        'path' => $path,
                        'sort_order' => $nextOrder++,
                    ]);
                    $imageChanged = true;
                }

                if (! empty($validated['image_url'])) {
                    $alreadyExists = $lockedProduct->images()->where('path', $validated['image_url'])->exists();
                    if (! $alreadyExists) {
                        ProductImage::create([
                            'product_id' => $lockedProduct->id,
                            'path' => $validated['image_url'],
                            'sort_order' => $nextOrder++,
                        ]);
                        $imageChanged = true;
                    }
                }

                $firstImage = $lockedProduct->images()->orderBy('sort_order')->orderBy('id')->first();
                $imagePath = $firstImage ? $firstImage->path : null;

                $normalizedBrand = ! empty($validated['brand']) ? trim($validated['brand']) : null;
                $normalizedSize = ! empty($validated['size']) ? trim($validated['size']) : null;

                $curatedFieldsChanged = $imageChanged
                    || $lockedProduct->title !== $validated['title']
                    || ($lockedProduct->brand ?? '') !== ($normalizedBrand ?? '')
                    || ($lockedProduct->size ?? '') !== ($normalizedSize ?? '')
                    || $lockedProduct->condition_grade !== $validated['condition_grade']
                    || ($lockedProduct->defect_notes ?? '') !== ($validated['defect_notes'] ?? '')
                    || $lockedProduct->description !== $validated['description'];

                $priceChanged = (int) $lockedProduct->price !== (int) $validated['price'];

                $needsRecuration = ($lockedProduct->status === 'rejected')
                    || ($lockedProduct->status === 'approved' && $curatedFieldsChanged);

                $newStatus = $needsRecuration ? 'pending' : $lockedProduct->status;

                $lockedProduct->update([
                    'category_id' => $validated['category_id'],
                    'title' => $validated['title'],
                    'brand' => $normalizedBrand,
                    'size' => $normalizedSize,
                    'condition_grade' => $validated['condition_grade'],
                    'defect_notes' => $validated['defect_notes'] ?? null,
                    'description' => $validated['description'],
                    'price' => $validated['price'],
                    'image' => $imagePath,
                    'status' => $newStatus,
                    'curation_note' => $needsRecuration ? null : $lockedProduct->curation_note,
                ]);

                $invalidatedOffers = 0;
                if ($needsRecuration || $priceChanged) {
                    $invalidatedOffers = Offer::where('product_id', $lockedProduct->id)
                        ->whereIn('status', ['pending', 'accepted'])
                        ->whereDoesntHave('order')
                        ->update(['status' => 'rejected']);
                }

                return [
                    'locked' => false,
                    'needsRecuration' => $needsRecuration,
                    'priceChanged' => $priceChanged,
                    'invalidatedOffers' => $invalidatedOffers,
                ];
            });
        } catch (\Throwable $e) {
            foreach ($newUploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }
            throw $e;
        }

        if ($outcome['locked']) {
            foreach ($newUploadedPaths as $path) {
                Storage::disk('public')->delete($path);
            }

            return redirect()->route('seller.products.index')
                ->with('error', __('messages.product_locked'));
        }

        // Delete removed physical files only AFTER DB transaction committed
        foreach ($filesToDeleteAfterCommit as $path) {
            Storage::disk('public')->delete($path);
        }

        if ($outcome['needsRecuration']) {
            $message = __('messages.product_updated_recuration');
        } elseif ($outcome['priceChanged'] && $outcome['invalidatedOffers'] > 0) {
            $message = __('messages.product_updated_offers_reset');
        } else {
            $message = __('messages.product_updated');
        }

        return redirect()->route('seller.products.index')
            ->with('success', $message);
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);

        $filesToDelete = [];

        $deleted = DB::transaction(function () use ($product, &$filesToDelete) {
            $lockedProduct = Product::with('images')->where('id', $product->id)->lockForUpdate()->firstOrFail();

            if (in_array($lockedProduct->status, ['reserved', 'sold'], true)) {
                return false;
            }

            foreach ($lockedProduct->images as $img) {
                if (! str_starts_with($img->path, 'http')) {
                    $filesToDelete[] = $img->path;
                }
            }

            if ($lockedProduct->image && ! str_starts_with($lockedProduct->image, 'http')) {
                $filesToDelete[] = $lockedProduct->image;
            }

            $lockedProduct->delete();

            return true;
        });

        if (! $deleted) {
            return back()->with('error', __('messages.product_locked'));
        }

        foreach (array_unique($filesToDelete) as $path) {
            Storage::disk('public')->delete($path);
        }

        return redirect()->route('seller.products.index')
            ->with('success', __('messages.product_deleted'));
    }

    protected function authorizeOwner(Request $request, Product $product): void
    {
        if ($product->seller_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }
    }
}
