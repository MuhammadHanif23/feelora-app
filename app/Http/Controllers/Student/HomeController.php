<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Letter;
use App\Models\MoodLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $moods = MoodLog::where('user_id', $user->id)
            ->where('logged_on', '>=', today()->subDays(6)->toDateString())
            ->get()->keyBy(fn ($m) => $m->logged_on->format('Y-m-d'));

        $week = collect(range(6, 0))->map(function ($i) use ($moods) {
            $d = today()->subDays($i);
            $m = $moods->get($d->format('Y-m-d'));
            return [
                'day' => $d->locale('id')->isoFormat('dd'),
                'mood' => $m?->mood,
                'emoji' => $m ? (MoodLog::MOODS[$m->mood]['emoji'] ?? '•') : null,
                'score' => $m ? (MoodLog::MOODS[$m->mood]['score'] ?? 3) : 0,
            ];
        });

        return view('student.home', [
            'week' => $week,
            'todayMood' => $moods->get(today()->format('Y-m-d')),
            'repliedLetters' => Letter::where('user_id', $user->id)->where('status', Letter::ANSWERED)->whereNull('read_by_user_at')->count(),
            'pendingLetters' => Letter::where('user_id', $user->id)->where('status', Letter::PENDING)->count(),
            'unreadChats' => Conversation::where('user_id', $user->id)->where('type', 'konselor')->get()->sum(fn ($c) => $c->unreadForUser()),
            'recent' => Conversation::where('user_id', $user->id)->orderByRaw('COALESCE(last_message_at, created_at) DESC')->limit(4)->get(),
        ]);
    }

    public function mood(Request $request): JsonResponse
    {
        $data = $request->validate([
            'mood' => ['required', 'in:'.implode(',', array_keys(MoodLog::MOODS))],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        MoodLog::updateOrCreate(
            ['user_id' => $request->user()->id, 'logged_on' => today()->toDateString()],
            ['mood' => $data['mood'], 'note' => $data['note'] ?? null]
        );

        return response()->json(['ok' => true, 'mood' => $data['mood']]);
    }
}
