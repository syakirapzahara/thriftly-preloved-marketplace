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
        $me = $request->user();
        $conversations = $this->chatService->recentConversations($me, 50);

        $activeProduct = null;
        $activeOtherUser = null;
        $messages = collect();

        if ($conversations->isNotEmpty()) {
            $first = $conversations->first();
            $activeProduct = $first->product;
            $activeOtherUser = $first->other_user;

            ChatMessage::where('product_id', $activeProduct->id)
                ->where('sender_id', $activeOtherUser->id)
                ->where('receiver_id', $me->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);

            $me->forgetUnreadMessagesCache();
            $first->unread_count = 0;

            $messages = $this->fetchThreadMessages($me, $activeProduct, $activeOtherUser);
            $activeProduct->loadMissing(['seller', 'category', 'images']);
        }

        return view('chat.index', [
            'conversations' => $conversations,
            'product' => $activeProduct,
            'otherUser' => $activeOtherUser,
            'messages' => $messages,
        ]);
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

        $conversations = $this->chatService->recentConversations($me, 50);
        $messages = $this->fetchThreadMessages($me, $product, $user);
        $product->load(['seller', 'category', 'images']);

        return view('chat.index', [
            'conversations' => $conversations,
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

    protected function fetchThreadMessages(User $me, Product $product, User $otherUser)
    {
        return ChatMessage::with('sender')
            ->where('product_id', $product->id)
            ->where(function ($q) use ($me, $otherUser) {
                $q->where(function ($q1) use ($me, $otherUser) {
                    $q1->where('sender_id', $me->id)->where('receiver_id', $otherUser->id);
                })->orWhere(function ($q2) use ($me, $otherUser) {
                    $q2->where('sender_id', $otherUser->id)->where('receiver_id', $me->id);
                });
            })
            ->orderBy('created_at')
            ->get();
    }

    protected function authorizeConversation(User $me, Product $product, User $otherUser, bool $forSending): void
    {
        if ($me->id === $otherUser->id || ! $otherUser->isMember()) {
            abort(403, __('messages.unauthorized_action'));
        }

        if ($product->seller_id !== $me->id && $product->seller_id !== $otherUser->id) {
            abort(403, __('messages.unauthorized_action'));
        }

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
