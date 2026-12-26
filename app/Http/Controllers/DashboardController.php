<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Services\ChatService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected ChatService $chatService) {}

    public function admin(): View
    {
        $stats = [
            'pending_curation' => Product::where('status', 'pending')->count(),
            'approved_products' => Product::where('status', 'approved')->count(),
            'total_products' => Product::count(),
            'total_orders' => Order::count(),
            'active_orders' => Order::whereIn('status', ['pending', 'in_progress'])->count(),
            'total_categories' => Category::count(),
            'total_reviews' => Review::count(),
        ];

        $recentPendingProducts = Product::with(['seller', 'category', 'images'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = Order::with(['buyer', 'seller', 'product.images'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPendingProducts', 'recentOrders'));
    }

    public function member(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'my_products' => $user->products()->count(),
            'approved_products' => $user->products()->where('status', 'approved')->count(),
            'pending_products' => $user->products()->where('status', 'pending')->count(),
            'incoming_offers' => Offer::whereHas('product', fn ($q) => $q->where('seller_id', $user->id))
                ->where('status', 'pending')
                ->count(),
            'pending_sales' => $user->sales()->where('status', 'pending')->count(),
            'incoming_orders' => $user->sales()->count(),
            'my_orders' => $user->orders()->count(),
            'active_my_orders' => $user->orders()->whereIn('status', ['pending', 'in_progress'])->count(),
            'unread_messages' => $user->unreadMessagesCount(),
        ];

        $recentOrders = $user->orders()
            ->with(['product.images', 'seller', 'review'])
            ->latest()
            ->take(5)
            ->get();

        $recentSales = $user->sales()
            ->with(['product.images', 'buyer'])
            ->latest()
            ->take(5)
            ->get();

        $recentIncomingOffers = Offer::with(['product.images', 'buyer'])
            ->whereHas('product', fn ($q) => $q->where('seller_id', $user->id))
            ->latest()
            ->take(5)
            ->get();

        $recentMyOffers = $user->offers()
            ->with(['product.images', 'order'])
            ->latest()
            ->take(5)
            ->get();

        $recentConversations = $this->chatService->recentConversations($user, 5);

        $sellerReviewStats = Review::whereHas('product', fn ($q) => $q->where('seller_id', $user->id))
            ->selectRaw('COUNT(*) as reviews_count, AVG(rating) as avg_rating')
            ->first();

        $profileStats = [
            'avg_rating' => ($sellerReviewStats && $sellerReviewStats->reviews_count > 0)
                ? round((float) $sellerReviewStats->avg_rating, 1)
                : null,
            'reviews_count' => (int) ($sellerReviewStats->reviews_count ?? 0),
            'sold_count' => $user->products()->where('status', 'sold')->count(),
        ];

        return view('member.dashboard', compact(
            'stats',
            'profileStats',
            'recentOrders',
            'recentSales',
            'recentIncomingOffers',
            'recentMyOffers',
            'recentConversations'
        ));
    }
}
