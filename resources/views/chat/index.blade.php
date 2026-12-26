@extends('layouts.app')

@section('title', __('messages.chat_inbox'))

@section('content')
<a href="{{ route('member.dashboard') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
</a>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold mb-0">{{ __('messages.chat_inbox') }}</h4>
    <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-secondary">{{ __('messages.catalog') }}</a>
</div>

<div class="card">
    <div class="list-group list-group-flush">
        @forelse($conversations as $conv)
            <a href="{{ route('chat.show', ['product' => $conv->product->id, 'user' => $conv->other_user->id]) }}"
               class="list-group-item list-group-item-action py-3 px-4 d-flex align-items-center gap-3">
                <img src="{{ $conv->product->imageUrl() }}" alt="{{ $conv->product->title }}"
                     style="width: 50px; height: 50px; object-fit: cover;" class="rounded border flex-shrink-0">

                <div class="flex-grow-1 overflow-hidden">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div class="fw-semibold text-dark small text-truncate">
                            {{ '@' . $conv->other_user->name }}
                            <span class="text-muted fw-normal ms-1">&middot; {{ $conv->product->title }}</span>
                        </div>
                        <small class="text-muted flex-shrink-0 ms-2">{{ $conv->latest_message->created_at->diffForHumans() }}</small>
                    </div>
                    <div class="d-flex justify-content-between align-items-center gap-2">
                        <div class="small text-muted text-truncate">
                            @if($conv->latest_message->sender_id === auth()->id())
                                <span class="text-success fw-semibold">{{ __('messages.chat_you_prefix') }}</span>
                            @endif
                            {{ $conv->latest_message->body }}
                        </div>
                        @if($conv->unread_count > 0)
                            <span class="badge badge-soft-danger">{{ $conv->unread_count }}</span>
                        @endif
                    </div>
                </div>
            </a>
        @empty
            <div class="text-center py-5 text-muted">
                <i class="bi bi-chat-dots fs-2 d-block mb-2"></i>
                <p class="small mb-3">{{ __('messages.no_messages_yet') }}</p>
                <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-success px-3">{{ __('messages.catalog') }}</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
