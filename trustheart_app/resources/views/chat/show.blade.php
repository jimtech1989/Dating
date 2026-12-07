@extends('layouts.app')
@section('title', 'Chat — LoveConnect')
@section('content')
<div class="container-wide chat-layout">
    <aside class="chat-list">
        <h2 class="chat-heading">Messages</h2>
        <a class="chat-list-item active" href="{{ route('chat.show', $conversation) }}">
            <span class="chat-avatar-placeholder">{{ strtoupper(substr($other?->name ?? '?', 0, 1)) }}</span>
            <span class="chat-list-meta"><strong>{{ $other?->name }}</strong>
                <small>{{ $other?->isOnline() ? 'Online now 🟢' : 'Last seen recently' }}</small></span>
        </a>
    </aside>

    <section class="chat-thread" x-data="chatComposer">
        <header class="chat-thread-head">
            <div>
                <strong>{{ $other?->name }}</strong>
                @if ($other?->isFaceVerified())
                    <span class="trust-badge trust-badge-on">Face Liveness ✓</span>
                @endif
            </div>
            <div class="chat-thread-actions">
                <form method="POST" action="{{ route('report', $other) }}">@csrf
                    <select name="category" class="search-select" style="width:auto;">
                        <option value="scam">Report: scam</option>
                        <option value="harassment">Report: harassment</option>
                        <option value="other">Report: other</option>
                    </select>
                    <button class="btn btn-outline-red btn-sm" type="submit">Report</button>
                </form>
            </div>
        </header>

        <div class="chat-messages" id="chat-messages">
            @foreach ($messages as $message)
                <div class="chat-bubble {{ $message->sender_id === auth()->id() ? 'chat-bubble-mine' : '' }}">
                    @if ($message->isDeletedForEveryone())
                        <em class="chat-deleted">Message deleted</em>
                    @else
                        <p>{{ $message->body }}</p>
                        <time>{{ $message->created_at->format('H:i') }}
                            @if ($message->sender_id === auth()->id() && $message->read_at)
                                · Seen ✓
                            @endif
                        </time>
                    @endif
                </div>
            @endforeach
            <div class="chat-pagination">{{ $messages->links() }}</div>
        </div>

        @if (session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif

        <form class="chat-composer" method="POST" action="{{ route('chat.send', $conversation) }}">
            @csrf
            <template x-if="warning">
                <div class="alert alert-warning" x-text="warning"></div>
            </template>
            <div class="chat-composer-row">
                <input type="text" name="body" x-model="body" @input="check()"
                       placeholder="Write a message…" class="form-input form-input-plain" autocomplete="off">
                <button class="btn btn-red" type="submit">Send</button>
            </div>
            <p class="chat-safety-note">🛡️ Never send money to anyone you haven't met. <a class="link-red" href="{{ route('trust.safety') }}">Safety tips</a></p>
        </form>
    </section>
</div>
@endsection
