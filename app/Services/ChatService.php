<?php

namespace App\Services;

use App\Models\ChatMessage;
use App\Models\User;
use Illuminate\Support\Collection;

class ChatService
{
    /**
     * Fetch the most recent conversations for a member using bounded SQL grouping
     * instead of loading all historical messages into PHP memory.
     *
     * @return Collection<int, object>
     */
    public function recentConversations(User $user, int $limit = 50): Collection
    {
        $latestIds = ChatMessage::query()
            ->selectRaw('MAX(id) as latest_id')
            ->where(function ($q) use ($user) {
                $q->where('sender_id', $user->id)
                    ->orWhere('receiver_id', $user->id);
            })
            ->groupByRaw('product_id, CASE WHEN sender_id = ? THEN receiver_id ELSE sender_id END', [$user->id])
            ->orderByRaw('MAX(id) DESC')
            ->limit($limit)
            ->pluck('latest_id');

        if ($latestIds->isEmpty()) {
            return collect();
        }

        $latestMessages = ChatMessage::with(['product.images', 'sender', 'receiver'])
            ->whereIn('id', $latestIds)
            ->orderByDesc('id')
            ->get();

        $unreadByPair = ChatMessage::query()
            ->selectRaw('product_id, sender_id, COUNT(*) as unread_count')
            ->where('receiver_id', $user->id)
            ->whereNull('read_at')
            ->groupBy('product_id', 'sender_id')
            ->get()
            ->keyBy(fn ($row) => $row->product_id . '-' . $row->sender_id);

        return $latestMessages
            ->filter(fn (ChatMessage $msg) => $msg->product !== null)
            ->map(function (ChatMessage $latest) use ($user, $unreadByPair) {
                $otherUser = $latest->sender_id === $user->id ? $latest->receiver : $latest->sender;
                $pairKey = $latest->product_id . '-' . $otherUser->id;

                return (object) [
                    'product' => $latest->product,
                    'other_user' => $otherUser,
                    'latest_message' => $latest,
                    'unread_count' => (int) ($unreadByPair[$pairKey]->unread_count ?? 0),
                ];
            })
            ->values();
    }
}
