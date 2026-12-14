<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ChatController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();

        $conversations = Conversation::where('counselor_id', $me->id)->where('type', 'konselor')->where('counselor_hidden', false)
            ->with('user')->orderByRaw('COALESCE(last_message_at, created_at) DESC')->get();

        $active = $request->filled('c') ? $conversations->firstWhere('id', (int) $request->query('c')) : null;
        $messages = collect();

        if ($active) {
            $messages = $active->messages()->orderBy('id')->get();
            $active->forceFill(['counselor_read_at' => now()])->save();
        }

        return view('counselor.chats', compact('conversations', 'active', 'messages'));
    }

    public function send(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeCounselor($request, $conversation);
        $data = $request->validate(['body' => ['required', 'string', 'max:2000']]);

        $message = Message::create([
            'conversation_id' => $conversation->id,
            'sender_type' => 'konselor',
            'sender_id' => $request->user()->id,
            'body' => trim($data['body']),
        ]);
        $conversation->forceFill(['last_message_at' => now(), 'counselor_read_at' => now()])->save();

        return response()->json(['messages' => [$message->toPayload()]]);
    }

    public function poll(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeCounselor($request, $conversation);
        $after = (int) $request->query('after', 0);

        $messages = $conversation->messages()->where('id', '>', $after)->where('sender_type', 'user')->orderBy('id')->get();
        if ($messages->isNotEmpty()) {
            $conversation->forceFill(['counselor_read_at' => now()])->save();
        }

        return response()->json(['messages' => $messages->map->toPayload()->values()]);
    }

    /** Konselor mengganti label obrolan di inbox miliknya (judul mahasiswa tidak berubah). */
    public function rename(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeCounselor($request, $conversation);
        $data = $request->validate(['title' => ['required', 'string', 'min:1', 'max:120']]);
        $conversation->update(['counselor_label' => trim($data['title'])]);

        return response()->json(['ok' => true, 'title' => $conversation->counselor_label]);
    }

    /** "Hapus" di sisi konselor = sembunyikan dari inbox; riwayat mahasiswa tetap utuh. */
    public function destroy(Request $request, Conversation $conversation): JsonResponse
    {
        $this->authorizeCounselor($request, $conversation);
        $conversation->update(['counselor_hidden' => true]);

        return response()->json(['ok' => true]);
    }

    private function authorizeCounselor(Request $request, Conversation $conversation): void
    {
        abort_unless($conversation->counselor_id === $request->user()->id && $conversation->type === 'konselor', 403);
    }
}
