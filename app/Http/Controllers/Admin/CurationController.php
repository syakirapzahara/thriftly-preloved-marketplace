<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CurationController extends Controller
{
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $query = Product::with(['seller', 'category', 'images'])->latest();

        if (in_array($status, ['pending', 'approved', 'rejected', 'reserved', 'sold'], true)) {
            $query->where('status', $status);
        }

        $products = $query->paginate(10)->withQueryString();

        $counts = Product::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.curation.index', compact('products', 'status', 'counts'));
    }

    public function approve(Request $request, Product $product): RedirectResponse
    {
        if (! in_array($product->status, ['pending', 'rejected'], true)) {
            return back()->with('error', __('messages.curation_invalid_status'));
        }

        $validated = $request->validate([
            'curation_note' => ['nullable', 'string', 'max:300'],
        ]);

        $product->update([
            'status' => 'approved',
            'curation_note' => ! empty($validated['curation_note'])
                ? $validated['curation_note']
                : __('messages.curation_approved'),
        ]);

        return back()->with('success', __('messages.curation_approved'));
    }

    public function reject(Request $request, Product $product): RedirectResponse
    {
        if (! in_array($product->status, ['pending', 'approved'], true)) {
            return back()->with('error', __('messages.curation_invalid_status'));
        }

        $validated = $request->validate([
            'curation_note' => ['required', 'string', 'max:300'],
        ]);

        DB::transaction(function () use ($product, $validated) {
            $product->update([
                'status' => 'rejected',
                'curation_note' => $validated['curation_note'],
            ]);

            Offer::where('product_id', $product->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->whereDoesntHave('order')
                ->update(['status' => 'rejected']);
        });

        return back()->with('success', __('messages.curation_rejected'));
    }
}
