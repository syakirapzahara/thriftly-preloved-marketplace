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
            ->with(['product.seller', 'order'])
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

        $hasActiveOffer = Offer::where('product_id', $product->id)
            ->where('buyer_id', $request->user()->id)
            ->where(function ($q) {
                $q->where('status', 'pending')
                    ->orWhere(function ($q2) {
                        $q2->where('status', 'accepted')->whereDoesntHave('order');
                    });
            })
            ->exists();

        if ($hasActiveOffer) {
            return back()->with('error', __('messages.offer_already_pending'));
        }

        $minOffer = (int) ceil($product->price * 0.5);

        $validated = $request->validate([
            'offered_price' => ['required', 'integer', 'min:' . $minOffer, 'lt:' . $product->price],
            'message' => ['nullable', 'string', 'max:300'],
        ], [
            'offered_price.lt' => __('messages.offer_invalid_price'),
            'offered_price.min' => __('messages.offer_invalid_price'),
        ]);

        Offer::create([
            'product_id' => $product->id,
            'buyer_id' => $request->user()->id,
            'offered_price' => $validated['offered_price'],
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()->route('buyer.offers.index')
            ->with('success', __('messages.offer_created'));
    }

    public function edit(Request $request, Offer $offer): View|RedirectResponse
    {
        if ($offer->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $offer->load('product');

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

        if ($offer->buyer_id !== $request->user()->id || $offer->status !== 'pending') {
            abort(403, __('messages.unauthorized_action'));
        }

        if ($offer->product->status !== 'approved') {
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

        $offer->update([
            'offered_price' => $validated['offered_price'],
            'message' => $validated['message'] ?? null,
        ]);

        return redirect()->route('buyer.offers.index')
            ->with('success', __('messages.offer_updated'));
    }

    public function destroy(Request $request, Offer $offer): RedirectResponse
    {
        $canCancelAccepted = $offer->status === 'accepted' && ! $offer->order()->exists();

        if ($offer->buyer_id !== $request->user()->id || (! ($offer->status === 'pending' || $canCancelAccepted))) {
            abort(403, __('messages.unauthorized_action'));
        }

        $offer->update(['status' => 'cancelled']);

        return redirect()->route('buyer.offers.index')
            ->with('success', __('messages.offer_cancelled'));
    }

    public function sellerIndex(Request $request): View
    {
        $offers = Offer::with(['product', 'buyer', 'order'])
            ->whereHas('product', fn ($q) => $q->where('seller_id', $request->user()->id))
            ->latest()
            ->paginate(10);

        return view('seller.offers.index', compact('offers'));
    }

    public function accept(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->product->seller_id !== $request->user()->id || $offer->status !== 'pending') {
            abort(403, __('messages.unauthorized_action'));
        }

        $accepted = DB::transaction(function () use ($offer) {
            $lockedProduct = Product::where('id', $offer->product_id)->lockForUpdate()->firstOrFail();

            if ($lockedProduct->status !== 'approved') {
                return false;
            }

            $offer->update(['status' => 'accepted']);

            Offer::where('product_id', $offer->product_id)
                ->where('id', '!=', $offer->id)
                ->whereIn('status', ['pending', 'accepted'])
                ->whereDoesntHave('order')
                ->update(['status' => 'rejected']);

            return true;
        });

        if (! $accepted) {
            return back()->with('error', __('messages.product_not_available'));
        }

        return back()->with('success', __('messages.offer_accepted'));
    }

    public function reject(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->product->seller_id !== $request->user()->id || $offer->status !== 'pending') {
            abort(403, __('messages.unauthorized_action'));
        }

        $offer->update(['status' => 'rejected']);

        return back()->with('success', __('messages.offer_rejected'));
    }

    public function revoke(Request $request, Offer $offer): RedirectResponse
    {
        if ($offer->product->seller_id !== $request->user()->id || $offer->status !== 'accepted' || $offer->order()->exists()) {
            abort(403, __('messages.unauthorized_action'));
        }

        $offer->update(['status' => 'cancelled']);

        return back()->with('success', __('messages.offer_revoked'));
    }
}
