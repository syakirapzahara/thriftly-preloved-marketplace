<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CurationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $query = Product::with(['seller', 'category'])->latest();

        if (in_array($status, ['pending', 'approved', 'rejected', 'reserved', 'sold'], true)) {
            $query->where('status', $status);
        }

        $products = $query->paginate(10)->withQueryString();

        return view('admin.curation.index', compact('products', 'status'));
    }

    public function approve(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'curation_note' => ['nullable', 'string', 'max:300'],
        ]);

        $product->update([
            'status' => 'approved',
            'curation_note' => $validated['curation_note'] ?: __('messages.curation_approved'),
        ]);

        return back()->with('success', __('messages.curation_approved'));
    }

    public function reject(Request $request, Product $product): RedirectResponse
    {
        $validated = $request->validate([
            'curation_note' => ['required', 'string', 'max:300'],
        ]);

        $product->update([
            'status' => 'rejected',
            'curation_note' => $validated['curation_note'],
        ]);

        return back()->with('success', __('messages.curation_rejected'));
    }
}
