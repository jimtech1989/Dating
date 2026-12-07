@extends('layouts.app')
@section('title', 'Messages — LoveConnect')
@section('content')
<div class="container-wide chat-layout">
    <aside class="chat-list">
        <h2 class="chat-heading">Messages</h2>
        @forelse ($conversations as $conversation)
            <a class="chat-list-item {{ request()->routeIs('chat.show') && request()->route('conversation')?->id === $conversation->id ? 'active' : '' }}"
               href="{{ route('chat.show', $conversation) }}">
                <span class="chat-avatar-placeholder">{{ strtoupper(substr($conversation->otherParticipant(auth()->id())?->name ?? '?', 0, 1)) }}</span>
                <span class="chat-list-meta">
                    <strong>{{ $conversation->otherParticipant(auth()->id())?->name }}</strong>
                    <small>{{ \Illuminate\Support\Str::limit($conversation->lastMessage?->body ?? 'Say hello 👋', 42) }}</small>
                </span>
                @if ($conversation->last_message_at?->gt(auth()->user()->conversations()->where('conversations.id', $conversation->id)->value('last_read_at') ?? '1970-01-01'))
                    <span class="chat-unread-dot" aria-label="Unread"></span>
                @endif
            </a>
        @empty
            <p class="auth-sub">No conversations yet — <a class="link-red-bold" href="{{ route('discover') }}">discover members</a> to start chatting.</p>
        @endforelse
    </aside>
    <section class="chat-empty">
        <p class="auth-sub">Select a conversation to start messaging.</p>
    </section>
</div>
@endsection
