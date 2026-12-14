<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Letter;
use App\Models\Message;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $from = today()->subDays(6);
        $letters = Letter::where('created_at', '>=', $from)->get()->groupBy(fn ($l) => $l->created_at->format('Y-m-d'));
        $messages = Message::where('created_at', '>=', $from)->get()->groupBy(fn ($m) => $m->created_at->format('Y-m-d'));

        $series = collect(range(6, 0))->map(function ($i) use ($letters, $messages) {
            $d = today()->subDays($i);
            $k = $d->format('Y-m-d');
            return [
                'label' => $d->locale('id')->isoFormat('dd D'),
                'letters' => $letters->get($k)?->count() ?? 0,
                'messages' => $messages->get($k)?->count() ?? 0,
            ];
        });

        return view('admin.dashboard', [
            'users' => [
                'mahasiswa' => User::where('role', 'mahasiswa')->count(),
                'konselor' => User::where('role', 'konselor')->count(),
                'admin' => User::where('role', 'admin')->count(),
            ],
            'letters' => [
                'total' => Letter::count(),
                'pending' => Letter::where('status', Letter::PENDING)->count(),
                'answered' => Letter::where('status', Letter::ANSWERED)->count(),
                'urgent' => Letter::where('status', Letter::PENDING)->where('is_urgent', true)->count(),
            ],
            'chats' => [
                'bot' => Conversation::where('type', 'bot')->count(),
                'konselor' => Conversation::where('type', 'konselor')->count(),
                'messages' => Message::count(),
            ],
            'series' => $series,
        ]);
    }
}
