<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::orderBy('name_id')->get();

        $query = Product::with(['category', 'seller'])
            ->where('status', 'approved')
            ->latest();

        if ($request->filled('search')) {
            $keyword = $request->string('search')->trim();
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'like', "%{$keyword}%")
                    ->orWhere('brand', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category_id', $request->integer('category'));
        }

        if ($request->filled('grade') && in_array($request->grade, ['A', 'B', 'C'], true)) {
            $query->where('condition_grade', $request->grade);
        }

        $products = $query->paginate(12)->withQueryString();

        return view('catalog.index', compact('products', 'categories'));
    }

    public function show(Request $request, Product $product): View
    {
        if (! in_array($product->status, ['approved', 'reserved', 'sold'], true)) {
            $user = $request->user();
            if (! $user || (! $user->isAdmin() && $user->id !== $product->seller_id)) {
                abort(404);
            }
        }

        $product->load(['category', 'seller', 'reviews.buyer']);

        $acceptedOffer = null;
        $pendingOffer = null;

        if ($request->user() && $request->user()->isMember() && $product->seller_id !== $request->user()->id) {
            $acceptedOffer = Offer::where('product_id', $product->id)
                ->where('buyer_id', $request->user()->id)
                ->where('status', 'accepted')
                ->whereDoesntHave('order')
                ->first();

            $pendingOffer = Offer::where('product_id', $product->id)
                ->where('buyer_id', $request->user()->id)
                ->where('status', 'pending')
                ->first();
        }

        return view('catalog.show', compact('product', 'acceptedOffer', 'pendingOffer'));
    }
}
