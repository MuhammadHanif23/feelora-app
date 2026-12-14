<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use App\Models\Letter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LetterController extends Controller
{
    public function index(Request $request): View
    {
        $status = in_array($request->query('status'), ['pending', 'dijawab', 'semua'], true) ? $request->query('status') : 'pending';

        $letters = Letter::query()
            ->when($status !== 'semua', fn ($q) => $q->where('status', $status))
            ->orderByDesc('is_urgent')
            ->when($status === 'pending', fn ($q) => $q->orderBy('id'), fn ($q) => $q->orderByDesc('id'))
            ->paginate(12)->withQueryString();

        return view('counselor.letters', [
            'letters' => $letters,
            'status' => $status,
            'counts' => [
                'pending' => Letter::where('status', Letter::PENDING)->count(),
                'dijawab' => Letter::where('status', Letter::ANSWERED)->count(),
                'semua' => Letter::count(),
            ],
        ]);
    }

    public function show(Letter $letter): View
    {
        return view('counselor.letter-show', ['letter' => $letter->load('answeredBy')]);
    }

    public function reply(Request $request, Letter $letter): RedirectResponse
    {
        $data = $request->validate([
            'reply' => ['required', 'string', 'min:10', 'max:5000'],
        ], ['reply.min' => 'Balasan minimal 10 karakter ya.']);

        if (! $letter->isPending()) {
            return redirect()->route('counselor.letters.show', $letter)
                ->with('toast', ['type' => 'error', 'text' => 'Surat ini sudah dijawab oleh konselor lain.']);
        }

        $letter->update([
            'reply' => trim($data['reply']),
            'status' => Letter::ANSWERED,
            'answered_by' => $request->user()->id,
            'answered_at' => now(),
            'read_by_user_at' => null,
        ]);


        return redirect()->route('counselor.letters')
            ->with('toast', ['type' => 'ok', 'text' => 'Balasan terkirim. Status surat #'.$letter->code.' kini "Dijawab" 💌']);
    }
}
