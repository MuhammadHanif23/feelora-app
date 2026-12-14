<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Letter extends Model
{
    public const PENDING = 'pending';
    public const ANSWERED = 'dijawab';

    protected $fillable = [
        'user_id', 'code', 'subject', 'body', 'mood', 'status', 'is_urgent',
        'reply', 'answered_by', 'answered_at', 'read_by_user_at',
    ];

    protected function casts(): array
    {
        return [
            'is_urgent' => 'boolean',
            'answered_at' => 'datetime',
            'read_by_user_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function answeredBy(): BelongsTo { return $this->belongsTo(User::class, 'answered_by'); }

    public function isPending(): bool { return $this->status === self::PENDING; }

    public function statusLabel(): string
    {
        return $this->isPending() ? 'Pending' : 'Dijawab';
    }

    public static function makeCode(): string
    {
        do {
            $code = strtoupper(substr(bin2hex(random_bytes(4)), 0, 6));
        } while (static::where('code', $code)->exists());

        return $code;
    }
}
