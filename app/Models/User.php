<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_NARRATOR = 'narrator';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'bio',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isNarrator(): bool
    {
        return $this->role === self::ROLE_NARRATOR;
    }

    public function claimedBooks(): HasMany
    {
        return $this->hasMany(Book::class, 'narrator_id');
    }

    public function activeBooks(): HasMany
    {
        return $this->claimedBooks()->whereIn('status', [
            Book::STATUS_IN_PROGRESS,
            Book::STATUS_PENDING_REVIEW,
            Book::STATUS_REVISION_REQUESTED,
        ]);
    }

    public function completedBooks(): HasMany
    {
        return $this->claimedBooks()->where('status', Book::STATUS_COMPLETED);
    }

    public function pushSubscriptions(): HasMany
    {
        return $this->hasMany(PushSubscription::class);
    }

    public function canClaimAnotherBook(): bool
    {
        $max = config('audiobooks.max_active_claims', 1);

        return $this->activeBooks()->count() < $max;
    }

    public function totalEarned(): float
    {
        return (float) $this->completedBooks()
            ->get()
            ->sum(fn (Book $book) => $book->total_payout);
    }
}
