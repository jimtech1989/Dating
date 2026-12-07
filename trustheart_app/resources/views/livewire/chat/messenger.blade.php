<div class="chat-thread" wire:poll.5s="markRead">
    <div class="chat-messages" id="livewire-messages">
        @foreach ($messages as $message)
            <div class="chat-bubble {{ $message->sender_id === auth()->id() ? 'chat-bubble-mine' : '' }}">
                @if ($message->isDeletedForEveryone())
                    <em class="chat-deleted">Message deleted</em>
                @else
                    <p>{{ $message->body }}</p>
                    <time>{{ $message->created_at->format('H:i') }}
                        @if ($message->sender_id === auth()->id() && $message->read_at) · Seen ✓ @endif
                    </time>
                @endif
            </div>
        @endforeach
    </div>

    @if ($warning)
        <div class="alert alert-warning">{{ $warning }}</div>
    @endif

    <form class="chat-composer" wire:submit.prevent="send">
        <div class="chat-composer-row">
            <input type="text" wire:model="body" placeholder="Write a message…" class="form-input form-input-plain">
            <button class="btn btn-red" type="submit">Send</button>
        </div>
        @error('body') <div class="alert alert-error">{{ $message }}</div> @enderror
    </form>
</div>
