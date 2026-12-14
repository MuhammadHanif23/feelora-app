<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Letter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $me = $request->user();

        $chats = Conversation::where('counselor_id', $me->id)->where('type', 'konselor')->where('counselor_hidden', false)
            ->with('user')->orderByRaw('COALESCE(last_message_at, created_at) DESC')->get();

        return view('counselor.dashboard', [
            'pendingCount' => Letter::where('status', Letter::PENDING)->count(),
            'urgentCount' => Letter::where('status', Letter::PENDING)->where('is_urgent', true)->count(),
            'answeredByMe' => Letter::where('answered_by', $me->id)->count(),
            'unreadChats' => $chats->sum(fn ($c) => $c->unreadForCounselor()),
            'pendingLetters' => Letter::where('status', Letter::PENDING)->orderByDesc('is_urgent')->orderBy('id')->limit(5)->get(),
            'chats' => $chats->take(5),
        ]);
    }
}
