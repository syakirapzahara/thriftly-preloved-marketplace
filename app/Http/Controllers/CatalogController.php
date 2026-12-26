<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function landing(): View
    {
        $categories = Category::withCount([
            'products' => fn ($q) => $q->where('status', 'approved'),
        ])->orderBy('name_id')->get();

        $featuredProducts = Product::with(['category', 'seller', 'images'])
            ->where('status', 'approved')
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'curated_products' => Product::whereIn('status', ['approved', 'reserved', 'sold'])->count(),
            'active_members' => User::where('role', 'member')->count(),
            'categories_count' => $categories->count(),
        ];

        return view('landing', compact('categories', 'featuredProducts', 'stats'));
    }

    public function index(Request $request): View
    {
        $categories = Category::orderBy('name_id')->get();

        $query = Product::with(['category', 'seller', 'images'])
            ->withCount('images')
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

        $product->load(['category', 'seller', 'images']);

        $acceptedOffer = null;
        $pendingOffer = null;

        if ($request->user() && $request->user()->isMember() && $product->seller_id !== $request->user()->id) {
            $acceptedOffer = Offer::where('product_id', $product->id)
                ->where('buyer_id', $request->user()->id)
                ->where('status', 'accepted')
                ->whereDoesntHave('order')
                ->latest()
                ->first();

            $pendingOffer = Offer::where('product_id', $product->id)
                ->where('buyer_id', $request->user()->id)
                ->where('status', 'pending')
                ->latest()
                ->first();
        }

        $sellerReviews = Review::with(['buyer', 'product'])
            ->whereHas('product', fn ($q) => $q->where('seller_id', $product->seller_id))
            ->latest()
            ->get();

        $sellerStats = [
            'avg_rating' => $sellerReviews->count() > 0 ? round((float) $sellerReviews->avg('rating'), 1) : null,
            'reviews_count' => $sellerReviews->count(),
            'sold_count' => Product::where('seller_id', $product->seller_id)->where('status', 'sold')->count(),
        ];

        $minOffer = (int) ceil($product->price * 0.5);

        return view('catalog.show', compact('product', 'acceptedOffer', 'pendingOffer', 'sellerStats', 'sellerReviews', 'minOffer'));
    }
}
