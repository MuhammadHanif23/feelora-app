<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Message;

class ChatBotService
{
    public function __construct(
        private OpenRouterClient $openRouter,
        private FallbackResponder $fallback,
    ) {}

    /**
     * Hasilkan balasan bot untuk pesan terakhir mahasiswa.
     *
     * @return array{text:string,online:bool,error:?string}
     */
    public function reply(Conversation $conversation, Message $latest, bool $urgent): array
    {
        $history = $conversation->messages()
            ->where('id', '<', $latest->id)
            ->orderByDesc('id')->limit(14)->get()->reverse()->values()
            ->map(fn (Message $m) => [
                'role' => $m->sender_type === 'user' ? 'user' : 'assistant',
                'content' => $m->body,
            ])->all();

        $messages = array_merge($history, [[
            'role' => 'user',
            'content' => $latest->body,
        ]]);
        $res = $this->openRouter->chat($messages);

        if ($res['reply'] !== null) {
            $text = $res['reply'];
            $online = true;
        } else {
            $turn = $conversation->messages()->where('sender_type', 'user')->count();
            $text = $this->fallback->reply($latest->body, $turn);
            $online = false;
        }

        if ($urgent) {
            $text .= "\n\n".config('feelora.crisis_text');
        }

        return ['text' => $text, 'online' => $online, 'error' => $res['error']];
    }
}
