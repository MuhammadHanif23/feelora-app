<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Letter;
use App\Models\Rating;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RatingController extends Controller
{
    /** Mahasiswa menilai konselor dari balasan surat atau obrolan yang pernah dibalas (1–5 bintang). */
    public function store(Request $request): JsonResponse
    {
        $data = $request->validate([
            'type' => ['required', 'in:letter,conversation'],
            'id' => ['required', 'integer'],
            'stars' => ['required', 'integer', 'between:1,5'],
            'comment' => ['nullable', 'string', 'max:255'],
        ]);

        $user = $request->user();

        if ($data['type'] === 'letter') {
            $letter = Letter::where('id', $data['id'])->where('user_id', $user->id)
                ->where('status', Letter::ANSWERED)->whereNotNull('answered_by')->firstOrFail();
            $counselorId = $letter->answered_by;
        } else {
            $conversation = Conversation::where('id', $data['id'])->where('user_id', $user->id)
                ->where('type', Conversation::TYPE_COUNSELOR)->whereNotNull('counselor_id')
                ->whereHas('messages', fn ($q) => $q->where('sender_type', 'konselor'))->firstOrFail();
            $counselorId = $conversation->counselor_id;
        }

        Rating::updateOrCreate(
            ['user_id' => $user->id, 'ratable_type' => $data['type'], 'ratable_id' => $data['id']],
            ['counselor_id' => $counselorId, 'stars' => $data['stars'], 'comment' => $data['comment'] ?? null]
        );

        return response()->json(['ok' => true, 'stars' => (int) $data['stars']]);
    }
}