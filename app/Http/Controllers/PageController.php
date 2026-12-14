<?php

namespace App\Http\Controllers;

use App\Models\Letter;
use App\Models\User;
use App\Services\CounselorStats;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function home(CounselorStats $stats): View
    {
        return view('welcome', [
            'counselors' => $stats->ranked()->take(4),
            'stats' => [
                'students' => User::where('role', User::ROLE_STUDENT)->count(),
                'counselors' => User::where('role', User::ROLE_COUNSELOR)->where('is_active', true)->count(),
                'letters' => Letter::count(),
                'answered' => Letter::where('status', Letter::ANSWERED)->count(),
            ],
        ]);
    }

    public function counselors(CounselorStats $stats): View
    {
        $ranked = $stats->ranked();

        // Tag spesialisasi unik untuk filter
        $tags = $ranked->flatMap(fn (User $c) => $c->specialtyTags())->unique()->sort()->values();

        return view('counselors', ['counselors' => $ranked, 'tags' => $tags]);
    }

    public function quiz(): View
    {
        return view('kuesioner');
    }

    public function dashboard(Request $request): RedirectResponse
    {
        return redirect()->route($request->user()->homeRoute());
    }
}