<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $stats = [
            'pending_curation' => Product::where('status', 'pending')->count(),
            'pending_payments' => Order::where('status', 'waiting_verification')->count(),
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
        ];

        $recentPendingProducts = Product::with(['seller', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentPayments = Order::with(['buyer', 'product'])
            ->where('status', 'waiting_verification')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recentPendingProducts', 'recentPayments'));
    }

    public function member(Request $request): View
    {
        $user = $request->user();

        $stats = [
            'my_products' => $user->products()->count(),
            'incoming_offers' => Offer::whereHas('product', fn ($q) => $q->where('seller_id', $user->id))
                ->where('status', 'pending')
                ->count(),
            'incoming_orders' => $user->sales()->count(),
            'my_orders' => $user->orders()->count(),
        ];

        $recentOrders = $user->orders()
            ->with(['product', 'seller'])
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
            ->with(['product'])
            ->latest()
            ->take(5)
            ->get();

        return view('member.dashboard', compact(
            'stats',
            'recentOrders',
            'recentSales',
            'recentIncomingOffers',
            'recentMyOffers'
        ));
    }
}
