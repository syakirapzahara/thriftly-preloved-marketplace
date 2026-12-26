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

        $product->load('images');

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

        $requestedOfferId = isset($validated['offer_id']) ? (int) $validated['offer_id'] : null;

        $result = DB::transaction(function () use ($request, $product, $address, $requestedOfferId, $validated) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            if ($lockedProduct->status !== 'approved') {
                return ['error' => __('messages.product_not_available')];
            }

            $offer = $this->findAcceptedOffer($request, $lockedProduct, $requestedOfferId, true);

            // If buyer explicitly submitted an accepted offer_id that was revoked/invalidated concurrently, abort cleanly
            if ($requestedOfferId !== null && ! $offer) {
                return ['error' => __('messages.offer_no_longer_valid')];
            }

            $finalPrice = $offer ? $offer->offered_price : $lockedProduct->price;
            $orderCode = $this->generateUniqueOrderCode();

            $order = Order::create([
                'order_code' => $orderCode,
                'product_id' => $lockedProduct->id,
                'buyer_id' => $request->user()->id,
                'seller_id' => $lockedProduct->seller_id,
                'offer_id' => $offer?->id,
                'address_id' => $address->id,
                'address_snapshot' => [
                    'recipient_name' => $address->recipient_name,
                    'phone' => $address->phone,
                    'address_line' => $address->address_line,
                    'city' => $address->city,
                    'postal_code' => $address->postal_code,
                ],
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

            return ['order' => $order];
        });

        if (isset($result['error'])) {
            return redirect()->route('products.show', $product)
                ->with('error', $result['error']);
        }

        return redirect()->route('buyer.orders.show', $result['order'])
            ->with('success', __('messages.order_created'));
    }

    public function buyerIndex(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['product.images', 'seller', 'review'])
            ->latest()
            ->paginate(10);

        return view('buyer.orders.index', compact('orders'));
    }

    public function buyerShow(Request $request, Order $order): View
    {
        if ($order->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $order->load(['product.images', 'seller', 'address', 'offer', 'review', 'cancelledBy']);

        return view('buyer.orders.show', compact('order'));
    }

    public function confirmReceived(Request $request, Order $order): RedirectResponse
    {
        if ($order->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $updated = DB::transaction(function () use ($order, $request) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if ($lockedOrder->buyer_id !== $request->user()->id || $lockedOrder->status !== 'in_progress') {
                return false;
            }

            $lockedProduct = Product::where('id', $lockedOrder->product_id)->lockForUpdate()->firstOrFail();

            $lockedOrder->update(['status' => 'completed']);
            $lockedProduct->update(['status' => 'sold']);

            return true;
        });

        if (! $updated) {
            return back()->with('error', __('messages.order_status_changed'));
        }

        return back()->with('success', __('messages.order_completed'));
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $isParticipant = $order->buyer_id === $request->user()->id || $order->seller_id === $request->user()->id;

        if (! $isParticipant) {
            abort(403, __('messages.unauthorized_action'));
        }

        $validated = $request->validate([
            'cancel_reason' => ['nullable', 'string', 'max:300'],
        ]);

        $cancelled = DB::transaction(function () use ($order, $request, $validated) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedOrder->status, ['pending', 'in_progress'], true)) {
                return false;
            }

            $lockedProduct = Product::where('id', $lockedOrder->product_id)->lockForUpdate()->firstOrFail();

            $lockedOrder->update([
                'status' => 'cancelled',
                'cancelled_by' => $request->user()->id,
                'cancel_reason' => ! empty($validated['cancel_reason']) ? trim($validated['cancel_reason']) : null,
            ]);

            if ($lockedProduct->status === 'reserved') {
                $lockedProduct->update(['status' => 'approved']);
            }

            return true;
        });

        if (! $cancelled) {
            return back()->with('error', __('messages.order_status_changed'));
        }

        return back()->with('success', __('messages.order_cancelled'));
    }

    public function sellerIndex(Request $request): View
    {
        $orders = $request->user()
            ->sales()
            ->with(['product.images', 'buyer', 'address', 'cancelledBy'])
            ->latest()
            ->paginate(10);

        return view('seller.orders.index', compact('orders'));
    }

    public function sellerShow(Request $request, Order $order): View
    {
        if ($order->seller_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $order->load(['product.images', 'buyer', 'address', 'offer', 'review', 'cancelledBy']);

        return view('seller.orders.show', compact('order'));
    }

    public function sellerConfirm(Request $request, Order $order): RedirectResponse
    {
        if ($order->seller_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $validated = $request->validate([
            'seller_note' => ['nullable', 'string', 'max:400'],
        ]);

        $updated = DB::transaction(function () use ($order, $validated) {
            $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

            if (! in_array($lockedOrder->status, ['pending', 'in_progress'], true)) {
                return false;
            }

            $lockedOrder->update([
                'seller_note' => $validated['seller_note'] ?? $lockedOrder->seller_note,
                'status' => 'in_progress',
            ]);

            return true;
        });

        if (! $updated) {
            return back()->with('error', __('messages.order_status_changed'));
        }

        return back()->with('success', __('messages.order_in_progress_saved'));
    }

    public function adminIndex(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Order::with(['product.images', 'buyer', 'seller', 'cancelledBy'])->latest();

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

    protected function findAcceptedOffer(Request $request, Product $product, ?int $offerId = null, bool $forUpdate = false): ?Offer
    {
        $query = Offer::where('product_id', $product->id)
            ->where('buyer_id', $request->user()->id)
            ->where('status', 'accepted')
            ->whereDoesntHave('order');

        if ($offerId) {
            $query->where('id', $offerId);
        }

        if ($forUpdate) {
            $query->lockForUpdate();
        }

        return $query->latest()->first();
    }

    protected function generateUniqueOrderCode(): string
    {
        do {
            $code = 'THF-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));
        } while (Order::where('order_code', $code)->exists());

        return $code;
    }
}
