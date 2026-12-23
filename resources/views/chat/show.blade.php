@extends('layouts.app')

@section('title', __('messages.chat_inbox') . ' — @' . $otherUser->name)

@section('content')
<div class="mb-3">
    <a href="{{ route('chat.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
        <i class="bi bi-arrow-left me-1"></i>{{ __('messages.chat_inbox') }}
    </a>
</div>

<div class="card shadow-sm">
    {{-- Pinned Product & Counterpart Header --}}
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}"
                 style="width: 52px; height: 52px; object-fit: cover;" class="rounded border">
            <div>
                <div class="fw-bold">{{ '@' . $otherUser->name }}</div>
                <a href="{{ route('products.show', $product) }}" class="small text-decoration-none text-success fw-semibold">
                    {{ $product->title }} &middot; {{ $product->formattedPrice() }}
                </a>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary rounded-pill">
                {{ __('messages.view_detail') }}
            </a>
            @if($product->status === 'approved' && $product->seller_id !== auth()->id())
                <a href="{{ route('buyer.checkout.show', $product) }}" class="btn btn-sm btn-success rounded-pill">
                    <i class="bi bi-bag-check me-1"></i>{{ __('messages.buy_now') }}
                </a>
            @endif
        </div>
    </div>

    {{-- Messages Thread --}}
    <div class="card-body bg-light" id="chatBody" style="max-height: 440px; overflow-y: auto;">
        @forelse($messages as $msg)
            @php $isMe = $msg->sender_id === auth()->id(); @endphp
            <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                <div class="p-3 rounded-3 shadow-sm {{ $isMe ? 'bg-success text-white' : 'bg-white border text-dark' }}" style="max-width: 75%;">
                    <div class="small fw-semibold mb-1 {{ $isMe ? 'opacity-75' : 'text-success' }}">
                        {{ '@' . $msg->sender->name }}
                    </div>
                    <div class="small" style="white-space: pre-line;">{{ $msg->body }}</div>
                    <div class="text-end mt-1 {{ $isMe ? 'opacity-75' : 'text-muted' }}" style="font-size: 0.7rem;">
                        {{ $msg->created_at->format('d M, H:i') }}
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center text-muted py-5 small">
                <i class="bi bi-chat-heart fs-2 d-block mb-2 text-success"></i>
                {{ __('messages.start_conversation_hint') }}
            </div>
        @endforelse
    </div>

    {{-- Message Input --}}
    <div class="card-footer bg-white py-3">
        <form action="{{ route('chat.store', ['product' => $product->id, 'user' => $otherUser->id]) }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="body" value="{{ old('body') }}"
                   class="form-control rounded-pill px-3 @error('body') is-invalid @enderror"
                   placeholder="{{ __('messages.chat_placeholder') }}" maxlength="1000" required autofocus>
            <button type="submit" class="btn btn-success rounded-pill px-4 fw-semibold flex-shrink-0">
                <i class="bi bi-send-fill me-1"></i>{{ __('messages.send_message') }}
            </button>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
const chatBody = document.getElementById('chatBody');
if (chatBody) chatBody.scrollTop = chatBody.scrollHeight;
</script>
@endpush
