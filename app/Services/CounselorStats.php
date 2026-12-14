<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\Letter;
use App\Models\Rating;
use App\Models\User;
use Illuminate\Support\Collection;

/**
 * Menghitung statistik & peringkat konselor dari data nyata.
 *
 *   Skor = (Jumlah Kasus × Bobot) + (Rata-rata Rating × 10)
 *   Kasus = surat yang dijawab + obrolan yang pernah dibalas konselor
 *   Bobot = 1,0 bila rating rata-rata ≥ 4 · 0,8 bila ≥ 3 · 0,5 bila di bawahnya · 0,8 bila belum ada rating
 */
class CounselorStats
{
    /** @return Collection<int, User> terurut dari skor tertinggi; tiap model diberi atribut kasus/rating/skor/rank */
    public function ranked(): Collection
    {
        $counselors = User::where('role', User::ROLE_COUNSELOR)->where('is_active', true)->get();

        $letters = Letter::where('status', Letter::ANSWERED)->whereNotNull('answered_by')
            ->selectRaw('answered_by, COUNT(*) as c')->groupBy('answered_by')->pluck('c', 'answered_by');

        $chats = Conversation::where('type', Conversation::TYPE_COUNSELOR)->whereNotNull('counselor_id')
            ->whereHas('messages', fn ($q) => $q->where('sender_type', 'konselor'))
            ->selectRaw('counselor_id, COUNT(*) as c')->groupBy('counselor_id')->pluck('c', 'counselor_id');

        $ratings = Rating::get()->groupBy('counselor_id');

        $rows = $counselors->map(function (User $c) use ($letters, $chats, $ratings) {
            $r = $ratings->get($c->id, collect());
            $count = $r->count();
            $avg = $count ? round($r->avg('stars'), 2) : 0.0;
            $cases = (int) ($letters[$c->id] ?? 0) + (int) ($chats[$c->id] ?? 0);

            $weight = $count === 0 ? 0.8 : ($avg >= 4 ? 1.0 : ($avg >= 3 ? 0.8 : 0.5));
            $dist = [];
            foreach ([5, 4, 3, 2, 1] as $star) {
                $dist[$star] = $r->where('stars', $star)->count();
            }

            $c->setAttribute('stat_cases', $cases);
            $c->setAttribute('stat_rating', $avg);
            $c->setAttribute('stat_reviews', $count);
            $c->setAttribute('stat_dist', $dist);
            $c->setAttribute('stat_score', round($cases * $weight + $avg * 10, 2));

            return $c;
        });

        return $rows->sortBy([['stat_score', 'desc'], ['name', 'asc']])->values()
            ->each(fn (User $c, int $i) => $c->setAttribute('stat_rank', $i + 1));
    }
}