<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use App\Services\ChatBotService;
use App\Services\CrisisDetector;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function bot(Request $request): View
    {
        return $this->workspace($request, Conversation::TYPE_BOT);
    }

    public function counselors(Request $request): View
    {
        return $this->workspace($request, Conversation::TYPE_COUNSELOR);
    }

    private function workspace(Request $request, string $type): View
    {
        $user = $request->user();

        $conversations = Conversation::where('user_id', $user->id)->where('type', $type)
            ->with('counselor')
            ->orderByRaw('COALESCE(last_message_at, created_at) DESC')
            ->get();

        $active = $request->filled('c') ? $conversations->firstWhere('id', (int) $request->query('c')) : null;
        $messages = collect();

        if ($active) {
            $messages = $active->messages()->orderBy('id')->get();
            $active->forceFill(['user_read_at' => now()])->save();
        }

        $counselors = $type === Conversation::TYPE_COUNSELOR
            ? User::where('role', User::ROLE_COUNSELOR)->where('is_active', true)->orderByDesc('is_available')->orderBy('name')->get()
            : collect();

        return view('student.chat', [
            'type' => $type,
            'conversations' => $conversations,
            'active' => $active,
            'messages' => $messages,
            'counselors' => $counselors,
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:bot,konselor'],
            'counselor_id' => ['nullable', 'required_if:type,konselor', 'integer'],
            'anonymous' => ['nullable', 'boolean'],
        ]);

        $title = 'Obrolan baru';
        $counselorId = null;

        if ($data['type'] === Conversation::TYPE_COUNSELOR) {
            $counselor = User::where('id', $data['counselor_id'])->where('role', User::ROLE_COUNSELOR)->where('is_active', true)->firstOrFail();
            $counselorId = $counselor->id;
            $title = 'Bersama '.Str::words($counselor->name, 2, '');
        }

        $anonymous = $data['type'] === Conversation::TYPE_COUNSELOR && (bool) ($data['anonymous'] ?? false);

        $conversation = Conversation::create([
            'user_id' => $request->user()->id,
            'counselor_id' => $counselorId,
            'type' => $data['type'],
            'title' => $title,
            'is_anonymous' => $anonymous,
            'anon_code' => $anonymous ? strtoupper(Str::random(5)) : null,
            'last_message_at' => now(),
        ]);

        return response()->json([
            'id' => $conversation->id,
            'title' => $conversation->title,
            'url' => route($data['type'] === 'bot' ? 'student.bot' : 'student.counselors', ['c' => $conversation->id]),
        ]);
    }

    public function send(Request $request, Conversation $conversation, ChatBotService $bot, CrisisDetector $crisis): JsonResponse
    {
        $this->authorizeOwner($request, $conversation);

        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);
        $body = trim($data['body']);
        $urgent = $crisis->isUrgent($body);

        $userMessage = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'user',
            'sender_id' => $request->user()->id,
            'body' => $body,
            'is_urgent' => $urgent,
        ]);

        // Judul otomatis dari pesan pertama (selama belum diganti manual).
        if (in_array($conversation->title, ['Obrolan baru'], true)) {
            $conversation->title = Str::limit(preg_replace('/\s+/', ' ', $body), 42, '…');
        }
        $conversation->last_message_at = now();
        $conversation->user_read_at = now();
        $conversation->counselor_hidden = false;
        $conversation->save();

        $out = ['title' => $conversation->title, 'messages' => [$userMessage->toPayload()], 'ai_online' => null];

        if ($conversation->type === Conversation::TYPE_BOT) {
            $result = $bot->reply($conversation, $userMessage, $urgent);

            $botMessage = Message::create([
                'conversation_id' => $conversation->id,
                'sender_type' => 'bot',
                'body' => $result['text'],
                'is_urgent' => $urgent,
            ]);
            $conversation->forceFill(['last_message_at' => now()])->save();

            $out['messages'][] = $botMessage->toPayload();
            $out['ai_online'] = $result['online'];
        }

        return response()->json($out);
    }

    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeOwner($request, $conversation);

        $after = (int) $request->query('after', 0);
        $messages = $conversation->messages()->where('id', '>', $after)->where('sender_type', '!=', 'user')->orderBy('id')->get();

        if ($messages->isNotEmpty()) {
            $conversation->forceFill(['user_read_at' => now()])->save();
        }

        return response()->json(['messages' => $messages->map->toPayload()->values()]);
    }

    public function rename(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeOwner($request, $conversation);
        $data = $request->validate(['title' => ['required', 'string', 'min:1', 'max:120']]);
        $conversation->update(['title' => trim($data['title'])]);

        return response()->json(['ok' => true, 'title' => $conversation->title]);
    }

    public function destroy(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeOwner($request, $conversation);
        $conversation->delete(); // pesan ikut terhapus (cascade)

        return response()->json(['ok' => true]);
    }

    private function authorizeOwner(Request $request, Conversation $conversation): void
    {
        abort_unless($conversation->user_id === $request->user()->id, 403);
    }
}
