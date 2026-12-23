<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function checkout(Request $request, Product $product): View|RedirectResponse
    {
        if ($product->seller_id === $request->user()->id) {
            return redirect()->route('products.show', $product)
                ->with('error', __('messages.cannot_buy_own_product'));
        }

        if ($product->status !== 'approved') {
            return redirect()->route('products.show', $product)
                ->with('error', __('messages.product_not_available'));
        }

        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->get();

        $offer = $this->findAcceptedOffer($request, $product);

        $finalPrice = $offer ? $offer->offered_price : $product->price;

        return view('buyer.orders.checkout', compact('product', 'addresses', 'offer', 'finalPrice'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($product->seller_id === $request->user()->id) {
            return redirect()->route('products.show', $product)
                ->with('error', __('messages.cannot_buy_own_product'));
        }

        if ($product->status !== 'approved') {
            return redirect()->route('products.show', $product)
                ->with('error', __('messages.product_not_available'));
        }

        $validated = $request->validate([
            'address_id' => ['required', 'exists:addresses,id'],
            'offer_id' => ['nullable', 'exists:offers,id'],
            'handover_method' => ['required', 'in:cod,direct_transfer'],
            'buyer_note' => ['nullable', 'string', 'max:400'],
        ]);

        $address = Address::where('id', $validated['address_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $offer = $this->findAcceptedOffer($request, $product, $validated['offer_id'] ?? null);

        $order = DB::transaction(function () use ($request, $product, $address, $offer, $validated) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            if ($lockedProduct->status !== 'approved') {
                abort(409, __('messages.product_not_available'));
            }

            $finalPrice = $offer ? $offer->offered_price : $lockedProduct->price;
            $orderCode = 'THF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $order = Order::create([
                'order_code' => $orderCode,
                'product_id' => $lockedProduct->id,
                'buyer_id' => $request->user()->id,
                'seller_id' => $lockedProduct->seller_id,
                'offer_id' => $offer?->id,
                'address_id' => $address->id,
                'final_price' => $finalPrice,
                'handover_method' => $validated['handover_method'],
                'buyer_note' => $validated['buyer_note'] ?? null,
                'status' => 'pending',
            ]);

            $lockedProduct->update(['status' => 'reserved']);

            Offer::where('product_id', $lockedProduct->id)
                ->when($offer, fn ($q) => $q->where('id', '!=', $offer->id))
                ->whereIn('status', ['pending', 'accepted'])
                ->whereDoesntHave('order')
                ->update(['status' => 'rejected']);

            return $order;
        });

        return redirect()->route('buyer.orders.show', $order)
            ->with('success', __('messages.order_created'));
    }

    public function buyerIndex(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['product', 'seller', 'review'])
            ->latest()
            ->paginate(10);

        return view('buyer.orders.index', compact('orders'));
    }

    public function buyerShow(Request $request, Order $order): View
    {
        if ($order->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $order->load(['product', 'seller', 'address', 'offer', 'review']);

        return view('buyer.orders.show', compact('order'));
    }

    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        if ($order->buyer_id !== $request->user()->id || $order->status !== 'in_progress') {
            abort(403, __('messages.unauthorized_action'));
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'completed']);
            $order->product->update(['status' => 'sold']);
        });

        return back()->with('success', __('messages.order_completed'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $isParticipant = $order->buyer_id === $request->user()->id || $order->seller_id === $request->user()->id;

        if (! $isParticipant || ! in_array($order->status, ['pending', 'in_progress'], true)) {
            abort(403, __('messages.unauthorized_action'));
        }

        DB::transaction(function () use ($order) {
            $order->update(['status' => 'cancelled']);
            $order->product->update(['status' => 'approved']);
        });

        return back()->with('success', __('messages.order_cancelled'));
    }

    public function sellerIndex(Request $request): View
    {
        $orders = $request->user()
            ->sales()
            ->with(['product', 'buyer', 'address'])
            ->latest()
            ->paginate(10);

        return view('seller.orders.index', compact('orders'));
    }

    public function sellerConfirm(Request $request, Order $order): RedirectResponse
    {
        if ($order->seller_id !== $request->user()->id || ! in_array($order->status, ['pending', 'in_progress'], true)) {
            abort(403, __('messages.unauthorized_action'));
        }

        $validated = $request->validate([
            'seller_note' => ['nullable', 'string', 'max:400'],
        ]);

        $order->update([
            'seller_note' => $validated['seller_note'] ?? $order->seller_note,
            'status' => 'in_progress',
        ]);

        return back()->with('success', __('messages.order_in_progress_saved'));
    }

    public function adminIndex(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Order::with(['product', 'buyer', 'seller'])->latest();

        if (in_array($status, ['pending', 'in_progress', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        $counts = Order::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalCount = Order::count();

        return view('admin.orders.index', compact('orders', 'status', 'counts', 'totalCount'));
    }

    protected function findAcceptedOffer(Request $request, Product $product, ?int $offerId = null): ?Offer
    {
        $query = Offer::where('product_id', $product->id)
            ->where('buyer_id', $request->user()->id)
            ->where('status', 'accepted')
            ->whereDoesntHave('order');

        if ($offerId) {
            $query->where('id', $offerId);
        }

        return $query->latest()->first();
    }
}
