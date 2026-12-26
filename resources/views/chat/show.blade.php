@extends('layouts.app')

@section('title', __('messages.chat_inbox') . ' — @' . $otherUser->name)

@section('content')
<a href="{{ route('chat.index') }}" class="page-back-link">
    <i class="bi bi-arrow-left"></i>{{ __('messages.chat_inbox') }}
</a>

<div class="card">
    {{-- Pinned Product & Counterpart Header --}}
    <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <img src="{{ $product->imageUrl() }}" alt="{{ $product->title }}"
                 style="width: 48px; height: 48px; object-fit: cover;" class="rounded border">
            <div>
                <div class="fw-bold small">{{ '@' . $otherUser->name }}</div>
                <a href="{{ route('products.show', $product) }}" class="small text-decoration-none text-success fw-medium">
                    {{ $product->title }} &middot; {{ $product->formattedPrice() }}
                </a>
            </div>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('products.show', $product) }}" class="btn btn-sm btn-outline-secondary">
                {{ __('messages.view_detail') }}
            </a>
            @if($product->status === 'approved' && $product->seller_id !== auth()->id())
                <a href="{{ route('buyer.checkout.show', $product) }}" class="btn btn-sm btn-success">
                    {{ __('messages.buy_now') }}
                </a>
            @endif
        </div>
    </div>

    {{-- Messages Thread --}}
    <div class="card-body" id="chatBody" style="max-height: 440px; overflow-y: auto; background-color: var(--thriftly-surface-subtle);">
        @forelse($messages as $msg)
            @php $isMe = $msg->sender_id === auth()->id(); @endphp
            <div class="d-flex mb-3 {{ $isMe ? 'justify-content-end' : 'justify-content-start' }}">
                <div class="px-3 py-2 rounded {{ $isMe ? 'bg-success text-white' : 'bg-white border text-dark' }}" style="max-width: 75%;">
                    <div class="small fw-semibold mb-1 {{ $isMe ? 'opacity-75' : 'text-success' }}" style="font-size: 0.76rem;">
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
                <i class="bi bi-chat-dots fs-3 d-block mb-2"></i>
                {{ __('messages.start_conversation_hint') }}
            </div>
        @endforelse
    </div>

    {{-- Message Input --}}
    <div class="card-footer bg-white py-3">
        <form action="{{ route('chat.store', ['product' => $product->id, 'user' => $otherUser->id]) }}" method="POST" class="d-flex gap-2">
            @csrf
            <input type="text" name="body" value="{{ old('body') }}"
                   class="form-control @error('body') is-invalid @enderror"
                   placeholder="{{ __('messages.chat_placeholder') }}" maxlength="1000" required autofocus>
            <button type="submit" class="btn btn-success px-4 flex-shrink-0">
                {{ __('messages.send_message') }}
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
