<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    public const TYPE_BOT = 'bot';
    public const TYPE_COUNSELOR = 'konselor';

    protected $fillable = [
        'user_id', 'counselor_id', 'type', 'title', 'counselor_label', 'is_anonymous', 'anon_code',
        'counselor_hidden', 'last_message_at', 'counselor_read_at', 'user_read_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'counselor_hidden' => 'boolean',
            'last_message_at' => 'datetime',
            'counselor_read_at' => 'datetime',
            'user_read_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function counselor(): BelongsTo { return $this->belongsTo(User::class, 'counselor_id'); }
    public function messages(): HasMany { return $this->hasMany(Message::class); }

    /** Nama mahasiswa sebagaimana terlihat oleh konselor. */
    public function studentDisplayName(): string
    {
        return $this->is_anonymous ? 'Anonim #'.$this->anon_code : ($this->user->name ?? 'Mahasiswa');
    }

    public function unreadForCounselor(): int
    {
        return $this->messages()
            ->where('sender_type', 'user')
            ->when($this->counselor_read_at, fn ($q) => $q->where('created_at', '>', $this->counselor_read_at))
            ->count();
    }

    public function unreadForUser(): int
    {
        return $this->messages()
            ->where('sender_type', 'konselor')
            ->when($this->user_read_at, fn ($q) => $q->where('created_at', '>', $this->user_read_at))
            ->count();
    }
}
