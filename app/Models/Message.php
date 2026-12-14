<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    protected $fillable = ['conversation_id', 'sender_type', 'sender_id', 'body', 'is_urgent'];

    protected function casts(): array
    {
        return ['is_urgent' => 'boolean'];
    }

    public function conversation(): BelongsTo { return $this->belongsTo(Conversation::class); }

    public function toPayload(): array
    {
        return [
            'id' => $this->id,
            'sender' => $this->sender_type,
            'body' => $this->body,
            'urgent' => $this->is_urgent,
            'time' => $this->created_at?->timezone(config('app.timezone'))->format('H:i'),
            'iso' => $this->created_at?->toIso8601String(),
        ];
    }
}
