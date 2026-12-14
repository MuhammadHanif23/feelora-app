<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MoodLog extends Model
{
    protected $fillable = ['user_id', 'mood', 'note', 'logged_on'];

    protected function casts(): array
    {
        return ['logged_on' => 'date:Y-m-d'];
    }

    public const MOODS = [
        'senang' => ['emoji' => '😄', 'label' => 'Senang', 'score' => 5],
        'tenang' => ['emoji' => '😌', 'label' => 'Tenang', 'score' => 4],
        'biasa'  => ['emoji' => '😐', 'label' => 'Biasa saja', 'score' => 3],
        'cemas'  => ['emoji' => '😰', 'label' => 'Cemas', 'score' => 2],
        'sedih'  => ['emoji' => '😢', 'label' => 'Sedih', 'score' => 1],
        'marah'  => ['emoji' => '😤', 'label' => 'Kesal', 'score' => 1],
    ];
}
