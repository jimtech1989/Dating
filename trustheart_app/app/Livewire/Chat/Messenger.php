<?php

namespace App\Livewire\Chat;

use App\Models\Conversation;
use App\Services\Chat\ChatService;
use Livewire\Component;

/**
 * Livewire 3 messenger window: real-time thread over Laravel Reverb with
 * typing indicators, read receipts and credit-aware sending.
 */
class Messenger extends Component
{
    public Conversation $conversation;

    public string $body = '';

    public ?string $warning = null;

    public function mount(Conversation $conversation): void
    {
        $this->conversation = $conversation;
    }

    public function send(ChatService $chat): void
    {
        if (trim($this->body) === '') {
            return;
        }

        $result = $chat->send(auth()->user(), $this->conversation, $this->body);

        if ($result['error'] !== null) {
            $this->addError('body', $result['error']);

            return;
        }

        $this->warning = $result['warning'];
        $this->body = '';

        $this->dispatch('message-sent');
    }

    public function markRead(): void
    {
        $this->conversation->messages()
            ->where('sender_id', '!=', auth()->id())
            ->whereNull('read_at')
            ->update(['read_at' => now()]);
    }

    public function render()
    {
        return view('livewire.chat.messenger', [
            'messages' => $this->conversation->messages()->visible()->with('sender')->latest()->limit(50)->get(),
        ]);
    }
}
