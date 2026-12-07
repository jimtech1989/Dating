<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\Chat\ChatService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    /** Old-Facebook-style messenger: conversation list + active thread. */
    public function index(Request $request)
    {
        $conversations = $request->user()->conversations()
            ->with(['lastMessage', 'initiator', 'recipient'])
            ->orderByDesc('last_message_at')
            ->get();

        return view('chat.index', ['conversations' => $conversations]);
    }

    public function show(Request $request, Conversation $conversation)
    {
        abort_unless(
            $conversation->participants()->where('users.id', $request->user()->id)->exists(),
            403
        );

        $messages = $conversation->messages()
            ->visible()
            ->with('sender')
            ->orderBy('created_at')
            ->paginate(50);

        return view('chat.show', [
            'conversation' => $conversation,
            'messages' => $messages,
            'other' => $conversation->otherParticipant($request->user()->id),
        ]);
    }

    public function send(Request $request, Conversation $conversation, ChatService $chat)
    {
        $request->validate([
            'body' => 'required_without:attachment|string|max:5000',
            'attachment' => 'nullable|file|max:10240',
            'reply_to' => 'nullable|integer',
        ]);

        $attachmentPath = null;
        if ($request->hasFile('attachment')) {
            $attachmentPath = $request->file('attachment')->store(
                'chat/'.$conversation->id,
                'private'
            );
        }

        $result = $chat->send(
            $request->user(),
            $conversation,
            (string) $request->input('body', ''),
            $attachmentPath ? Message::TYPE_PHOTO : Message::TYPE_TEXT,
            $attachmentPath
        );

        if ($result['error'] !== null) {
            return response()->json(['error' => $result['error']], 402);
        }

        return response()->json([
            'message' => $result['message'],
            'warning' => $result['warning'],
            'low_credit' => $request->user()->creditBalance() <= config('trustheart.chat.low_balance_threshold', 10),
        ]);
    }

    public function messages(Request $request, Conversation $conversation)
    {
        $after = $request->input('after');

        return response()->json(
            $conversation->messages()
                ->visible()
                ->when($after, fn ($q) => $q->where('id', '>', $after))
                ->orderBy('id')
                ->get()
        );
    }

    public function markRead(Request $request, Conversation $conversation)
    {
        $conversation->messages()
            ->where('sender_id', '!=', $request->user()->id)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return response()->json(['ok' => true]);
    }

    public function start(Request $request, User $user, ChatService $chat)
    {
        $result = $chat->startConversation($request->user(), $user);

        return redirect()->route('chat.show', $result['conversation']);
    }

    public function typing(Request $request, Conversation $conversation)
    {
        broadcast(new \App\Events\UserTyping($conversation->id, $request->user()->id));

        return response()->json(['ok' => true]);
    }
}
