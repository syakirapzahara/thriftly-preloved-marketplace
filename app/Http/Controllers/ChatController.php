<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Product;
use App\Models\User;
use App\Services\ChatService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function __construct(protected ChatService $chatService) {}

    public function index(Request $request): View
    {
        $conversations = $this->chatService->recentConversations($request->user(), 50);

        return view('chat.index', compact('conversations'));
    }

    public function show(Request $request, Product $product, User $user): View
    {
        $me = $request->user();
        $this->authorizeConversation($me, $product, $user, false);

        ChatMessage::where('product_id', $product->id)
            ->where('sender_id', $user->id)
            ->where('receiver_id', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $me->forgetUnreadMessagesCache();

        $messages = ChatMessage::with('sender')
            ->where('product_id', $product->id)
            ->where(function ($q) use ($me, $user) {
                $q->where(function ($q1) use ($me, $user) {
                    $q1->where('sender_id', $me->id)->where('receiver_id', $user->id);
                })->orWhere(function ($q2) use ($me, $user) {
                    $q2->where('sender_id', $user->id)->where('receiver_id', $me->id);
                });
            })
            ->orderBy('created_at')
            ->get();

        $product->load(['seller', 'category', 'images']);

        return view('chat.show', [
            'product' => $product,
            'otherUser' => $user,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, Product $product, User $user): RedirectResponse
    {
        $me = $request->user();
        $this->authorizeConversation($me, $product, $user, true);

        $validated = $request->validate([
            'body' => ['required', 'string', 'max:1000'],
        ]);

        ChatMessage::create([
            'product_id' => $product->id,
            'sender_id' => $me->id,
            'receiver_id' => $user->id,
            'body' => trim($validated['body']),
        ]);

        return redirect()->route('chat.show', ['product' => $product->id, 'user' => $user->id]);
    }

    protected function authorizeConversation(User $me, Product $product, User $otherUser, bool $forSending): void
    {
        if ($me->id === $otherUser->id || ! $otherUser->isMember()) {
            abort(403, __('messages.unauthorized_action'));
        }

        if ($product->seller_id !== $me->id && $product->seller_id !== $otherUser->id) {
            abort(403, __('messages.unauthorized_action'));
        }

        // Prevent accessing or starting chat on unapproved/rejected products (unless viewing an existing prior thread)
        if (! in_array($product->status, ['approved', 'reserved', 'sold'], true)) {
            $hasExistingThread = ChatMessage::where('product_id', $product->id)
                ->where(function ($q) use ($me, $otherUser) {
                    $q->where(function ($q1) use ($me, $otherUser) {
                        $q1->where('sender_id', $me->id)->where('receiver_id', $otherUser->id);
                    })->orWhere(function ($q2) use ($me, $otherUser) {
                        $q2->where('sender_id', $otherUser->id)->where('receiver_id', $me->id);
                    });
                })
                ->exists();

            if (! $hasExistingThread || ($forSending && $product->status === 'rejected')) {
                abort(403, __('messages.product_not_available'));
            }
        }
    }
}
