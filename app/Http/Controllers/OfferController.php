<?php

namespace App\Http\Controllers;

use App\Models\Offer;
use App\Models\Product;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OfferController extends Controller
{
    public function buyerIndex(Request $request): View
    {
        $offers = $request->user()
            ->offers()
            ->with(['product.seller', 'product.images', 'order'])
            ->latest()
            ->paginate(10);

        return view('buyer.offers.index', compact('offers'));
    }

    public function store(Request $request, Product $product): RedirectResponse
    {
        if ($product->seller_id === $request->user()->id) {
            return back()->with('error', __('messages.cannot_offer_own_product'));
        }

        if ($product->status !== 'approved') {
            return back()->with('error', __('messages.product_not_available'));
        }

        $minOffer = (int) ceil($product->price * 0.5);

        $validated = $request->validate([
            'offered_price' => ['required', 'integer', 'min:' . $minOffer, 'lt:' . $product->price],
            'message' => ['nullable', 'string', 'max:300'],
        ], [
            'offered_price.lt' => __('messages.offer_invalid_price'),
            'offered_price.min' => __('messages.offer_invalid_price'),
        ]);

        $error = DB::transaction(function () use ($request, $product, $validated) {
            $lockedProduct = Product::where('id', $product->id)->lockForUpdate()->firstOrFail();

            if ($lockedProduct->status !== 'approved') {
                return __('messages.product_not_available');
            }

            $hasActiveOffer = Offer::where('product_id', $lockedProduct->id)
                ->where('buyer_id', $request->user()->id)
                ->where(function ($q) {
                    $q->where('status', 'pending')
                        ->orWhere(function ($q2) {
                            $q2->where('status', 'accepted')->whereDoesntHave('order');
                        });
                })
                ->lockForUpdate()
                ->exists();

            if ($hasActiveOffer) {
                return __('messages.offer_already_pending');
            }

            Offer::create([
                'product_id' => $lockedProduct->id,
                'buyer_id' => $request->user()->id,
                'offered_price' => $validated['offered_price'],
                'message' => $validated['message'] ?? null,
                'status' => 'pending',
            ]);

            return null;
        });

        if ($error !== null) {
            return back()->with('error', $error);
        }

        return redirect()->route('buyer.offers.index')
            ->with('success', __('messages.offer_created'));
    }

    public function edit(Request $request, Offer $offer): View|RedirectResponse
    {
        if ($offer->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $offer->load('product.images');

        if ($offer->status !== 'pending' || $offer->product->status !== 'approved') {
            return redirect()->route('buyer.offers.index')
                ->with('error', __('messages.product_not_available'));
        }

        $minOffer = (int) ceil($offer->product->price * 0.5);

        return view('buyer.offers.edit', compact('offer', 'minOffer'));
    }

    public function update(Request $request, Offer $offer): RedirectResponse
    {
        $offer->load('product');

        if ($offer->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        if ($offer->status !== 'pending' || $offer->product->status !== 'approved') {
            return redirect()->route('buyer.offers.index')
                ->with('error', __('messages.product_not_available'));
        }

        $minOffer = (int) ceil($offer->product->price * 0.5);

        $validated = $request->validate([
            'offered_price' => ['required', 'integer', 'min:' . $minOffer, 'lt:' . $offer->product->price],
            'message' => ['nullable', 'string', 'max:300'],
        ], [
            'offered_price.lt' => __('messages.offer_invalid_price'),
            'offered_price.min' => __('messages.offer_invalid_price'),
        ]);

        $updated = DB::transaction(function () use ($offer, $validated) {
            $lockedOffer = Offer::where('id', $offer->id)->lockForUpdate()->firstOrFail();
            $lockedProduct = Product::where('id', $lockedOffer->product_id)->lockForUpdate()->firstOrFail();

            if ($lockedOffer->status !== 'pending' || $lockedProduct->status !== 'approved') {
                return false;
            }

            $lockedOffer->update([
                'offered_price' => $validated['offered_price'],
                'message' => $validated['message'] ?? null,
            ]);

            return true;
        });

        if (! $updated) {
            return redirect()->route('buyer.offers.index')
                ->with('error', __('messages.product_not_available'));
        }

        return redirect()->route('buyer.offers.index')
            ->with('success', __('messages.offer_updated'));
    }

    public function destroy(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $cancelled = DB::transaction(function () use ($offer) {
            $lockedOffer = Offer::where('id', $offer->id)->lockForUpdate()->firstOrFail();
            $canCancelAccepted = $lockedOffer->status === 'accepted' && ! $lockedOffer->order()->exists();

            if (! ($lockedOffer->status === 'pending' || $canCancelAccepted)) {
                return false;
            }

            $lockedOffer->update(['status' => 'cancelled']);

            return true;
        });

        if (! $cancelled) {
            return redirect()->route('buyer.offers.index')
                ->with('error', __('messages.offer_no_longer_valid'));
        }

        return redirect()->route('buyer.offers.index')
            ->with('success', __('messages.offer_cancelled'));
    }

    public function sellerIndex(Request $request): View
    {
        $offers = Offer::with(['product.images', 'buyer', 'order'])
            ->whereHas('product', fn ($q) => $q->where('seller_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return view('seller.offers.index', compact('offers'));
    }

    public function accept(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->product->seller_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $result = DB::transaction(function () use ($offer) {
            $lockedProduct = Product::where('id', $offer->product_id)->lockForUpdate()->firstOrFail();
            $lockedOffer = Offer::where('id', $offer->id)->lockForUpdate()->firstOrFail();

            if ($lockedOffer->status !== 'pending') {
                return 'offer_invalid';
            }

            if ($lockedProduct->status !== 'approved') {
                return 'product_unavailable';
            }

            $lockedOffer->update(['status' => 'accepted']);

            Offer::where('product_id', $lockedOffer->product_id)
                ->where('id', '!=', $lockedOffer->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->whereDoesntHave('order')
                ->update(['status' => 'rejected']);

            return 'ok';
        });

        if ($result === 'offer_invalid') {
            return back()->with('error', __('messages.offer_no_longer_valid'));
        }

        if ($result === 'product_unavailable') {
            return back()->with('error', __('messages.product_not_available'));
        }

        return back()->with('success', __('messages.offer_accepted'));
    }

    public function reject(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->product->seller_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $rejected = DB::transaction(function () use ($offer) {
            $lockedOffer = Offer::where('id', $offer->id)->lockForUpdate()->firstOrFail();

            if ($lockedOffer->status !== 'pending') {
                return false;
            }

            $lockedOffer->update(['status' => 'rejected']);

            return true;
        });

        if (! $rejected) {
            return back()->with('error', __('messages.offer_no_longer_valid'));
        }

        return back()->with('success', __('messages.offer_rejected'));
    }

    public function revoke(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->product->seller_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $revoked = DB::transaction(function () use ($offer) {
            $lockedOffer = Offer::where('id', $offer->id)->lockForUpdate()->firstOrFail();

            if ($lockedOffer->status !== 'accepted' || $lockedOffer->order()->exists()) {
                return false;
            }

            $lockedOffer->update(['status' => 'cancelled']);

            return true;
        });

        if (! $revoked) {
            return back()->with('error', __('messages.offer_no_longer_valid'));
        }

        return back()->with('success', __('messages.offer_revoked'));
    }
}
