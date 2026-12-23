<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\ChatMessage;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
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

        $recentPendingProducts = Product::with(['seller', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentOrders = Order::with(['buyer', 'seller', 'product'])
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
            ->with(['product', 'seller', 'review'])
            ->latest()
            ->take(5)
            ->get();

        $recentSales = $user->sales()
            ->with(['product', 'buyer'])
            ->latest()
            ->take(5)
            ->get();

        $recentIncomingOffers = Offer::with(['product', 'buyer'])
            ->whereHas('product', fn ($q) => $q->where('seller_id', $user->id))
            ->latest()
            ->take(5)
            ->get();

        $recentMyOffers = $user->offers()
            ->with(['product', 'order'])
            ->latest()
            ->take(5)
            ->get();

        $allMessages = ChatMessage::with(['product', 'sender', 'receiver'])
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->latest()
            ->get();

        $recentConversations = $allMessages
            ->groupBy(function (ChatMessage $msg) use ($user) {
                $otherId = $msg->sender_id === $user->id ? $msg->receiver_id : $msg->sender_id;

                return $msg->product_id . '-' . $otherId;
            })
            ->map(function ($group) use ($user) {
                $latest = $group->first();
                $otherUser = $latest->sender_id === $user->id ? $latest->receiver : $latest->sender;
                $unreadCount = $group->where('receiver_id', $user->id)->whereNull('read_at')->count();

                return (object) [
                    'product' => $latest->product,
                    'other_user' => $otherUser,
                    'latest_message' => $latest,
                    'unread_count' => $unreadCount,
                ];
            })
            ->take(5)
            ->values();

        $sellerReviews = Review::whereHas('product', fn ($q) => $q->where('seller_id', $user->id));
        $profileStats = [
            'avg_rating' => $sellerReviews->count() > 0 ? round((float) $sellerReviews->avg('rating'), 1) : null,
            'reviews_count' => $sellerReviews->count(),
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
