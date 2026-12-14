<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Letter;
use App\Models\MoodLog;
use App\Models\Rating;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $letters = Letter::where('user_id', $user->id)->with('answeredBy')->orderByDesc('id')->get();
        $newReplies = $letters->where('status', Letter::ANSWERED)->whereNull('read_by_user_at')->pluck('id')->all();

        // Tandai sudah dibaca setelah "baru" dihitung untuk tampilan ini.
        if ($newReplies) {
            Letter::whereIn('id', $newReplies)->update(['read_by_user_at' => now()]);
        }

        return view('student.history', [
            'tab' => in_array($request->query('tab'), ['surat', 'obrolan', 'mood'], true) ? $request->query('tab') : 'surat',
            'letters' => $letters,
            'newReplies' => $newReplies,
            'letterRatings' => Rating::where('user_id', $user->id)->where('ratable_type', 'letter')->pluck('stars', 'ratable_id'),
            'chatRatings' => Rating::where('user_id', $user->id)->where('ratable_type', 'conversation')->pluck('stars', 'ratable_id'),
            'conversations' => Conversation::where('user_id', $user->id)->with('counselor')->withCount('messages')
                ->withExists(['messages as counselor_replied' => fn ($q) => $q->where('sender_type', 'konselor')])
                ->orderByRaw('COALESCE(last_message_at, created_at) DESC')->get(),
            'moodLogs' => MoodLog::where('user_id', $user->id)->orderByDesc('logged_on')->limit(30)->get(),
        ]);
    }
}