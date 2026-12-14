<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_STUDENT = 'mahasiswa';
    public const ROLE_COUNSELOR = 'konselor';
    public const ROLE_ADMIN = 'admin';

    protected $fillable = [
        'name', 'email', 'password',
                'role', 'is_active', 'nim', 'prodi', 'specialty', 'degree', 'education', 'certifications', 'is_verified', 'bio', 'is_available', 'accent',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
            'is_available' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function isAdmin(): bool { return $this->role === self::ROLE_ADMIN; }
    public function isCounselor(): bool { return $this->role === self::ROLE_COUNSELOR; }
    public function isStudent(): bool { return $this->role === self::ROLE_STUDENT; }

    public function homeRoute(): string
    {
        return match ($this->role) {
            self::ROLE_ADMIN => 'admin.dashboard',
            self::ROLE_COUNSELOR => 'counselor.dashboard',
            default => 'student.home',
        };
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name));
        $i = mb_strtoupper(mb_substr($parts[0] ?? '?', 0, 1));
        if (count($parts) > 1) {
            $i .= mb_strtoupper(mb_substr(end($parts), 0, 1));
        }
        return $i;
    }

        /** Nama lengkap dengan gelar, mis. "Raka Pratama, M.Psi". */
    public function displayName(): string
    {
        return $this->degree ? $this->name.', '.$this->degree : $this->name;
    }

    /** Spesialisasi sebagai daftar tag (dipisah koma atau titik tengah). */
    public function specialtyTags(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/[,·]/u', (string) $this->specialty))));
    }

    public function certificationList(): array
    {
        return array_values(array_filter(array_map('trim', preg_split('/\R/u', (string) $this->certifications))));
    }

    public function conversations(): HasMany { return $this->hasMany(Conversation::class); }
    public function letters(): HasMany { return $this->hasMany(Letter::class); }
    public function moodLogs(): HasMany { return $this->hasMany(MoodLog::class); }
}
