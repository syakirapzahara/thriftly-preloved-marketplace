<?php

namespace App\Http\Controllers;

use App\Models\Address;
use App\Models\Offer;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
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

        $offer = null;
        if ($request->filled('offer_id')) {
            $offer = Offer::where('id', $request->integer('offer_id'))
                ->where('product_id', $product->id)
                ->where('buyer_id', $request->user()->id)
                ->where('status', 'accepted')
                ->whereDoesntHave('order')
                ->first();
        }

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
        ]);

        $address = Address::where('id', $validated['address_id'])
            ->where('user_id', $request->user()->id)
            ->firstOrFail();

        $offer = null;
        if (! empty($validated['offer_id'])) {
            $offer = Offer::where('id', $validated['offer_id'])
                ->where('product_id', $product->id)
                ->where('buyer_id', $request->user()->id)
                ->where('status', 'accepted')
                ->whereDoesntHave('order')
                ->firstOrFail();
        }

        $order = DB::transaction(function () use ($request, $product, $address, $offer) {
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
                'status' => 'pending_payment',
            ]);

            $lockedProduct->update(['status' => 'reserved']);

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

    public function uploadPayment(Request $request, Order $order): RedirectResponse
    {
        if ($order->buyer_id !== $request->user()->id || $order->status !== 'pending_payment') {
            abort(403, __('messages.unauthorized_action'));
        }

        $request->validate([
            'payment_proof' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($order->payment_proof) {
            Storage::disk('public')->delete($order->payment_proof);
        }

        $path = $request->file('payment_proof')->store('payments', 'public');

        $order->update([
            'payment_proof' => $path,
            'status' => 'waiting_verification',
        ]);

        return back()->with('success', __('messages.payment_uploaded'));
    }

    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        if ($order->buyer_id !== $request->user()->id || $order->status !== 'shipped') {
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
        if ($order->buyer_id !== $request->user()->id || $order->status !== 'pending_payment') {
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

    public function updateTracking(Request $request, Order $order): RedirectResponse
    {
        if ($order->seller_id !== $request->user()->id || $order->status !== 'paid') {
            abort(403, __('messages.unauthorized_action'));
        }

        $validated = $request->validate([
            'tracking_number' => ['required', 'string', 'max:100'],
        ]);

        $order->update([
            'tracking_number' => $validated['tracking_number'],
            'status' => 'shipped',
        ]);

        return back()->with('success', __('messages.tracking_saved'));
    }

    public function adminIndex(Request $request): View
    {
        $status = $request->query('status', 'waiting_verification');

        $query = Order::with(['product', 'buyer', 'seller'])->latest();

        if (in_array($status, ['pending_payment', 'waiting_verification', 'paid', 'shipped', 'completed', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $orders = $query->paginate(10)->withQueryString();

        return view('admin.payments.index', compact('orders', 'status'));
    }

    public function verifyPayment(Order $order): RedirectResponse
    {
        if ($order->status !== 'waiting_verification') {
            return back()->with('error', __('messages.unauthorized_action'));
        }

        $order->update(['status' => 'paid']);

        return back()->with('success', __('messages.payment_verified'));
    }

    public function rejectPayment(Order $order): RedirectResponse
    {
        if ($order->status !== 'waiting_verification') {
            return back()->with('error', __('messages.unauthorized_action'));
        }

        $order->update(['status' => 'pending_payment']);

        return back()->with('success', __('messages.payment_rejected'));
    }
}
