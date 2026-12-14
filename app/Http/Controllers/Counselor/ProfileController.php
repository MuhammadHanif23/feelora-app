<?php

namespace App\Http\Controllers\Counselor;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('counselor.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'degree' => ['nullable', 'string', 'max:40'],
            'education' => ['nullable', 'string', 'max:160'],
            'certifications' => ['nullable', 'string', 'max:1000'],
            'specialty' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:600'],
            'accent' => ['nullable', 'regex:/^#[0-9a-fA-F]{6}$/'],
        ]);

        $request->user()->update([
            'degree' => $data['degree'] ?? null,
            'education' => $data['education'] ?? null,
            'certifications' => $data['certifications'] ?? null,
            'specialty' => $data['specialty'] ?? null,
            'bio' => $data['bio'] ?? null,
            'accent' => $data['accent'] ?? '#a78bfa',
            'is_available' => $request->boolean('is_available'),
        ]);

        return back()->with('toast', ['type' => 'ok', 'text' => 'Profil konselor diperbarui.']);
    }
}