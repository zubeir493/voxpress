<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\Storage;

class Book extends Model
{
    public const STATUS_AVAILABLE = 'available';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_PENDING_REVIEW = 'pending_review';
    public const STATUS_REVISION_REQUESTED = 'revision_requested';
    public const STATUS_COMPLETED = 'completed';

    public const STATUSES = [
        self::STATUS_AVAILABLE,
        self::STATUS_IN_PROGRESS,
        self::STATUS_PENDING_REVIEW,
        self::STATUS_REVISION_REQUESTED,
        self::STATUS_COMPLETED,
    ];

    protected $fillable = [
        'title',
        'author',
        'cover_image',
        'page_count',
        'rate_per_page',
        'status',
        'narrator_id',
        'created_by',
        'production_notes',
        'claimed_at',
        'submitted_at',
        'approved_at',
        'revision_count',
    ];

    protected function casts(): array
    {
        return [
            'page_count' => 'integer',
            'rate_per_page' => 'decimal:2',
            'claimed_at' => 'datetime',
            'submitted_at' => 'datetime',
            'approved_at' => 'datetime',
            'revision_count' => 'integer',
        ];
    }

    public function narrator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'narrator_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(BookSubmission::class)->orderByDesc('created_at')->orderByDesc('id');
    }

    public function latestSubmission(): HasOne
    {
        return $this->hasOne(BookSubmission::class)->latestOfMany();
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AVAILABLE);
    }

    public function scopePendingReview(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING_REVIEW);
    }

    public function getTotalPayoutAttribute(): float
    {
        return round($this->page_count * (float) $this->rate_per_page, 2);
    }

    public function getCoverUrlAttribute(): ?string
    {
        if (! $this->cover_image) {
            return null;
        }

        if (str_starts_with($this->cover_image, 'http://') || str_starts_with($this->cover_image, 'https://')) {
            return $this->cover_image;
        }

        return Storage::disk('public')->url($this->cover_image);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'Available',
            self::STATUS_IN_PROGRESS => 'In Progress',
            self::STATUS_PENDING_REVIEW => 'Pending Review',
            self::STATUS_REVISION_REQUESTED => 'Revision Requested',
            self::STATUS_COMPLETED => 'Completed',
            default => ucfirst(str_replace('_', ' ', $this->status)),
        };
    }

    public function statusBadgeClasses(): string
    {
        return match ($this->status) {
            self::STATUS_AVAILABLE => 'bg-[#EEF0EF] text-[#3A4741] ring-[#D5DCDA]',
            self::STATUS_IN_PROGRESS => 'bg-[#F1F7F4] text-[#005C49] ring-[#C8E0D6]',
            self::STATUS_PENDING_REVIEW => 'bg-[#E6F1EC] text-[#004C3F] ring-[#BDD4C9]',
            self::STATUS_REVISION_REQUESTED => 'bg-[#FBEFF0] text-[#8E2430] ring-[#EAC8CC]',
            self::STATUS_COMPLETED => 'bg-[#D7EBE2] text-[#00382E] ring-[#A8D0BE]',
            default => 'bg-[#EEF0EF] text-[#3A4741] ring-[#D5DCDA]',
        };
    }

    public function coverToneClasses(): string
    {
        $palettes = [
            'bg-[#E8F1ED] text-[#004C3F]',
            'bg-[#DFECE6] text-[#003F34]',
            'bg-[#EEF2F0] text-[#1E4A3E]',
            'bg-[#E3EEE9] text-[#0B4F41]',
            'bg-[#F0F4F2] text-[#285247]',
        ];

        $index = abs((int) ($this->id ?? crc32((string) $this->title))) % count($palettes);

        return $palettes[$index];
    }

    public function canBeSubmitted(): bool
    {
        return in_array($this->status, [
            self::STATUS_IN_PROGRESS,
            self::STATUS_REVISION_REQUESTED,
        ], true);
    }
}
