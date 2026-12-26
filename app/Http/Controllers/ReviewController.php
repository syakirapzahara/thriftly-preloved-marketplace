<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Review;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function buyerIndex(Request $request): View
    {
        $reviews = $request->user()
            ->reviews()
            ->with(['product.images', 'order'])
            ->latest()
            ->paginate(10);

        return view('buyer.reviews.index', compact('reviews'));
    }

    public function create(Request $request, Order $order): View|RedirectResponse
    {
        if ($order->buyer_id !== $request->user()->id || $order->status !== 'completed') {
            abort(403, __('messages.unauthorized_action'));
        }

        if ($order->review) {
            return redirect()->route('buyer.orders.show', $order)
                ->with('error', __('messages.already_reviewed'));
        }

        $order->load('product.images');

        return view('buyer.reviews.create', compact('order'));
    }

    public function store(Request $request, Order $order): RedirectResponse
    {
        if ($order->buyer_id !== $request->user()->id || $order->status !== 'completed') {
            abort(403, __('messages.unauthorized_action'));
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        try {
            $created = DB::transaction(function () use ($order, $request, $validated) {
                $lockedOrder = Order::where('id', $order->id)->lockForUpdate()->firstOrFail();

                if ($lockedOrder->buyer_id !== $request->user()->id || $lockedOrder->status !== 'completed') {
                    abort(403, __('messages.unauthorized_action'));
                }

                if ($lockedOrder->review()->exists()) {
                    return false;
                }

                Review::create([
                    'order_id' => $lockedOrder->id,
                    'product_id' => $lockedOrder->product_id,
                    'buyer_id' => $request->user()->id,
                    'rating' => $validated['rating'],
                    'comment' => $validated['comment'],
                ]);

                return true;
            });
        } catch (UniqueConstraintViolationException) {
            $created = false;
        }

        if (! $created) {
            return redirect()->route('buyer.orders.show', $order)
                ->with('error', __('messages.already_reviewed'));
        }

        return redirect()->route('buyer.reviews.index')
            ->with('success', __('messages.review_created'));
    }

    public function edit(Request $request, Review $review): View
    {
        if ($review->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $review->load('product.images');

        return view('buyer.reviews.edit', compact('review'));
    }

    public function update(Request $request, Review $review): RedirectResponse
    {
        if ($review->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'max:1000'],
        ]);

        $review->update($validated);

        return redirect()->route('buyer.reviews.index')
            ->with('success', __('messages.review_updated'));
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        if ($review->buyer_id !== $request->user()->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        $review->delete();

        return redirect()->route('buyer.reviews.index')
            ->with('success', __('messages.review_deleted'));
    }

    public function adminIndex(): View
    {
        $reviews = Review::with(['product.images', 'buyer'])
            ->latest()
            ->paginate(10);

        return view('admin.reviews.index', compact('reviews'));
    }

    public function adminDestroy(Review $review): RedirectResponse
    {
        $review->delete();

        return back()->with('success', __('messages.review_deleted'));
    }
}
