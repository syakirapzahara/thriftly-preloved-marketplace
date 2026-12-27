@extends('layouts.app')

@section('title', __('messages.chat_inbox'))

@section('content')
<div class="d-flex justify-content-between align-items-end mb-3">
    <div>
        <a href="{{ route('member.dashboard') }}" class="page-back-link">
            <i class="bi bi-arrow-left"></i>{{ __('messages.dashboard') }}
        </a>
        <h1 class="page-title mb-0">{{ __('messages.chat_inbox') }}</h1>
    </div>
    <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-outline-secondary">
        <i class="bi bi-grid me-1"></i>{{ __('messages.catalog') }}
    </a>
</div>

<div class="chat-shell">
    <div class="row g-0">
        {{-- Left Pane: Conversations List --}}
        <div class="col-lg-4 chat-sidebar">
            <div class="p-3 border-bottom bg-white sticky-top">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search"></i></span>
                    <input type="text" id="chatSearchInput" class="form-control bg-light border-start-0"
                           placeholder="{{ __('messages.search_conversations') }}">
                </div>
            </div>

            <div id="conversationList">
                @forelse($conversations as $conv)
                    @php
                        $isActive = $product && $otherUser
                            && $conv->product->id === $product->id
                            && $conv->other_user->id === $otherUser->id;
                    @endphp
                    <a href="{{ route('chat.show', ['product' => $conv->product->id, 'user' => $conv->other_user->id]) }}"
                       class="chat-thread-item {{ $isActive ? 'active' : '' }}"
                       data-search="{{ strtolower($conv->other_user->name . ' ' . $conv->product->title) }}">
                        <img src="{{ $conv->product->imageUrl() }}" alt="{{ $conv->product->title }}"
                             style="width: 44px; height: 44px; object-fit: cover;" class="rounded border flex-shrink-0">
                        <div class="flex-grow-1 overflow-hidden">
                            <div class="d-flex justify-content-between align-items-baseline gap-1">
                                <span class="fw-semibold small text-truncate">{{ '@' . $conv->other_user->name }}</span>
                                <span class="text-muted flex-shrink-0" style="font-size: 0.68rem;">{{ $conv->latest_message->created_at->diffForHumans(null, true) }}</span>
                            </div>
                            <div class="text-success text-truncate" style="font-size: 0.72rem; font-weight: 500;">
                                {{ $conv->product->title }}
                            </div>
                            <div class="d-flex justify-content-between align-items-center gap-1 mt-1">
                                <div class="text-muted text-truncate" style="font-size: 0.74rem;">
                                    @if($conv->latest_message->sender_id === auth()->id())
                                        <span class="fw-semibold text-dark">{{ __('messages.chat_you_prefix') }}</span>
                                    @endif
                                    {{ $conv->latest_message->body }}
                                </div>
                                @if($conv->unread_count > 0)
                                    <span class="badge badge-soft-danger flex-shrink-0">{{ $conv->unread_count }}</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-5 px-3 text-muted small">
                        <i class="bi bi-chat-dots fs-3 d-block mb-2"></i>
                        {{ __('messages.no_messages_yet') }}
                    </div>
                @endforelse
            </div>
        </div>

        {{-- Right Pane: Active Conversation Preview & Live Reply --}}
        <div class="col-lg-8 d-flex flex-column">
            @if($product && $otherUser)
                {{-- Pinned Context Header --}}
                <div class="p-3 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-3 overflow-hidden">
                        <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}"
                             style="width: 44px; height: 44px; object-fit: cover;" class="rounded border flex-shrink-0">
                        <div class="overflow-hidden">
                            <a href="{{ route('users.show', $otherUser->name) }}" class="fw-bold small text-dark text-decoration-none">
                                {{ '@' . $otherUser->name }}
                            </a>
                            <div class="text-truncate">
                                <a href="{{ route('products.show', $product) }}" class="small text-success text-decoration-none fw-medium">
                                    {{ $product->title }} &middot; {{ $product->formattedPrice() }}
                                </a>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-2 flex-shrink-0">
                        <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">
                            {{ __('messages.view_detail') }}
                        </a>
                        @if($product->status === 'approved' && $product->seller_id !== auth()->id())
                            <a href="{{ route('buyer.checkout.show', $product) }}" class="btn btn-sm btn-success">
                                <i class="bi bi-bag-check me-1"></i>{{ __('messages.buy_now') }}
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Messages Scroll Area --}}
                <div class="chat-messages-scroll flex-grow-1" id="chatBody">
                    @forelse($messages as $msg)
                        @php $isMe = $msg->sender_id === auth()->id(); @endphp
                        <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                            <div class="px-3 py-2 rounded {{ $isMe ? 'bg-success text-white' : 'bg-white border text-dark' }}" style="max-width: 78%;">
                                <div class="fw-semibold mb-1 {{ $isMe ? 'opacity-75' : 'text-success' }}" style="font-size: 0.72rem;">
                                    {{ '@' . $msg->sender->name }}
                                </div>
                                <div class="small" style="white-space: pre-line;">{{ $msg->body }}</div>
                                <div class="text-end mt-1 {{ $isMe ? 'opacity-75' : 'text-muted' }}" style="font-size: 0.68rem;">
                                    {{ $msg->created_at->format('d M, H:i') }}
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5 small">
                            <i class="bi bi-chat-dots fs-2 d-block mb-2"></i>
                            {{ __('messages.start_conversation_hint') }}
                        </div>
                    @endforelse
                </div>

                {{-- Reply Composer --}}
                <div class="p-3 bg-white border-top">
                    <form action="{{ route('chat.store', ['product' => $product->id, 'user' => $otherUser->id]) }}" method="POST" class="d-flex gap-2">
                        @csrf
                        <input type="text" name="body" value="{{ old('body') }}"
                               class="form-control @error('body') is-invalid @enderror"
                               placeholder="{{ __('messages.chat_placeholder') }}" maxlength="1000" required autofocus>
                        <button type="submit" class="btn btn-success px-4 flex-shrink-0">
                            <i class="bi bi-send me-1"></i>{{ __('messages.send_message') }}
                        </button>
                    </form>
                </div>
            @else
                <div class="d-flex flex-column align-items-center justify-content-center text-center p-5 flex-grow-1 text-muted">
                    <i class="bi bi-chat-square-text fs-1 mb-2 opacity-50"></i>
                    <p class="small mb-3">{{ __('messages.select_conversation_hint') }}</p>
                    <a href="{{ route('catalog.index') }}" class="btn btn-sm btn-success px-3">{{ __('messages.explore_catalog') }}</a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chatBody = document.getElementById('chatBody');
if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;

const searchInput = document.getElementById('chatSearchInput');
if (searchInput) {
    searchInput.addEventListener('input', () => {
        const q = searchInput.value.trim().toLowerCase();
        document.querySelectorAll('#conversationList .chat-thread-item').forEach(el => {
            el.style.display = !q || (el.dataset.search || '').includes(q) ? '' : 'none';
        });
    });
}
</script>
@endpush
