<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $products = $request->user()
            ->products()
            ->with('category')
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
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:80'],
            'size' => ['required', 'string', 'max:50'],
            'condition_grade' => ['required', 'in:A,B,C'],
            'defect_notes' => ['nullable', 'required_if:condition_grade,C', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ], [
            'defect_notes.required_if' => __('messages.grade_c_defect_required'),
        ]);

        $imagePath = $validated['image_url'] ?? null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $request->user()->products()->create([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'brand' => $validated['brand'],
            'size' => $validated['size'],
            'condition_grade' => $validated['condition_grade'],
            'defect_notes' => $validated['defect_notes'] ?? null,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'image' => $imagePath,
            'status' => 'pending',
        ]);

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

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:150'],
            'brand' => ['required', 'string', 'max:80'],
            'size' => ['required', 'string', 'max:50'],
            'condition_grade' => ['required', 'in:A,B,C'],
            'defect_notes' => ['nullable', 'required_if:condition_grade,C', 'string', 'max:500'],
            'description' => ['required', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:10000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'image_url' => ['nullable', 'url', 'max:500'],
        ], [
            'defect_notes.required_if' => __('messages.grade_c_defect_required'),
        ]);

        $imagePath = $product->image;
        $imageChanged = false;
        if ($request->hasFile('image')) {
            if ($product->image && ! str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $request->file('image')->store('products', 'public');
            $imageChanged = true;
        } elseif (! empty($validated['image_url']) && $validated['image_url'] !== $product->image) {
            if ($product->image && ! str_starts_with($product->image, 'http')) {
                Storage::disk('public')->delete($product->image);
            }
            $imagePath = $validated['image_url'];
            $imageChanged = true;
        }

        $curatedFieldsChanged = $imageChanged
            || $product->title !== $validated['title']
            || $product->brand !== $validated['brand']
            || $product->size !== $validated['size']
            || $product->condition_grade !== $validated['condition_grade']
            || ($product->defect_notes ?? '') !== ($validated['defect_notes'] ?? '')
            || $product->description !== $validated['description'];

        $needsRecuration = ($product->status === 'rejected')
            || ($product->status === 'approved' && $curatedFieldsChanged);

        $newStatus = $needsRecuration ? 'pending' : $product->status;

        $product->update([
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'brand' => $validated['brand'],
            'size' => $validated['size'],
            'condition_grade' => $validated['condition_grade'],
            'defect_notes' => $validated['defect_notes'] ?? null,
            'description' => $validated['description'],
            'price' => $validated['price'],
            'image' => $imagePath,
            'status' => $newStatus,
            'curation_note' => $needsRecuration ? null : $product->curation_note,
        ]);

        if ($needsRecuration) {
            Offer::where('product_id', $product->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->whereDoesntHave('order')
                ->update(['status' => 'rejected']);
        }

        return redirect()->route('seller.products.index')
            ->with('success', $needsRecuration ? __('messages.product_updated_recuration') : __('messages.product_updated'));
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->authorizeOwner($request, $product);

        if (in_array($product->status, ['reserved', 'sold'], true)) {
            return back()->with('error', __('messages.product_locked'));
        }

        if ($product->image && ! str_starts_with($product->image, 'http')) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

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
