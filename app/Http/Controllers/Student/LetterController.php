<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use App\Models\MoodLog;
use App\Services\CrisisDetector;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterController extends Controller
{
    public function create(Request $request): View
    {
        return view('student.letter-create', [
            'pending' => Letter::where('user_id', $request->user()->id)->where('status', Letter::PENDING)->count(),
        ]);
    }

    public function store(Request $request, CrisisDetector $crisis): RedirectResponse
    {
        $data = $request->validate([
            'subject' => ['required', 'string', 'min:3', 'max:140'],
            'body' => ['required', 'string', 'min:20', 'max:5000'],
            'mood' => ['nullable', 'in:'.implode(',', array_keys(MoodLog::MOODS))],
        ], [
            'body.min' => 'Ceritamu minimal 20 karakter ya, supaya konselor punya cukup konteks.',
        ]);

        $urgent = $crisis->isUrgent($data['subject'].' '.$data['body']);

        $letter = Letter::create([
            'user_id' => $request->user()->id,
            'code' => Letter::makeCode(),
            'subject' => trim($data['subject']),
            'body' => trim($data['body']),
            'mood' => $data['mood'] ?? null,
            'status' => Letter::PENDING,
            'is_urgent' => $urgent,
        ]);


        return redirect()->route('student.history', ['tab' => 'surat'])
            ->with('toast', ['type' => 'ok', 'text' => 'Suratmu terkirim secara anonim ✉️ Status: Pending. Balasan akan muncul di sini.'])
            ->with('sent_letter', $letter->code);
    }
}
