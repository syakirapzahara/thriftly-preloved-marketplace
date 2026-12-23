<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();

        $allMessages = ChatMessage::with(['product', 'sender', 'receiver'])
            ->where(function ($q) use ($me) {
                $q->where('sender_id', $me->id)
                    ->orWhere('receiver_id', $me->id);
            })
            ->latest()
            ->get();

        $conversations = $allMessages
            ->groupBy(function (ChatMessage $msg) use ($me) {
                $otherId = $msg->sender_id === $me->id ? $msg->receiver_id : $msg->sender_id;

                return $msg->product_id . '-' . $otherId;
            })
            ->map(function ($group) use ($me) {
                $latest = $group->first();
                $otherUser = $latest->sender_id === $me->id ? $latest->receiver : $latest->sender;
                $unreadCount = $group->where('receiver_id', $me->id)->whereNull('read_at')->count();

                return (object) [
                    'product' => $latest->product,
                    'other_user' => $otherUser,
                    'latest_message' => $latest,
                    'unread_count' => $unreadCount,
                ];
            })
            ->values();

        return view('chat.index', compact('conversations'));
    }

    public function show(Request $request, Product $product, User $user): View
    {
        $me = $request->user();
        $this->authorizeConversation($me, $product, $user);

        ChatMessage::where('product_id', $product->id)
            ->where('sender_id', $user->id)
            ->where('receiver_id', $me->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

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

        $product->load('seller', 'category');

        return view('chat.show', [
            'product' => $product,
            'otherUser' => $user,
            'messages' => $messages,
        ]);
    }

    public function store(Request $request, Product $product, User $user): RedirectResponse
    {
        $me = $request->user();
        $this->authorizeConversation($me, $product, $user);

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

    protected function authorizeConversation(User $me, Product $product, User $otherUser): void
    {
        if ($me->id === $otherUser->id || ! $otherUser->isMember()) {
            abort(403, __('messages.unauthorized_action'));
        }

        if ($product->seller_id !== $me->id && $product->seller_id !== $otherUser->id) {
            abort(403, __('messages.unauthorized_action'));
        }
    }
}
