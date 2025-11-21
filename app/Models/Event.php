<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'slug',
        'description',
        'location',
        'start_at',
        'end_at',
        'capacity',
        'rsvp_deadline',
        'is_public',
    ];

    protected $casts = [
        'start_at'      => 'datetime',
        'end_at'        => 'datetime',
        'rsvp_deadline' => 'datetime',
        'is_public'     => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    public function getPublicUrlAttribute(): string
    {
        return url('/e/' . $this->slug);
    }

    public function remainingCapacity(): ?int
    {
        if (is_null($this->capacity)) {
            return null;
        }

        $count = $this->rsvps()->where('status', '!=', 'cancelled')->count();

        return max($this->capacity - $count, 0);
    }

    public function isRsvpOpen(): bool
    {
        if (! $this->is_public) return false;
        if ($this->rsvp_deadline && $this->rsvp_deadline->isPast()) return false;
        if ($this->start_at->isPast()) return false;

        return true;
    }

    public static function boot()
    {
        parent::boot();

        static::creating(function (Event $event) {
            if (! $event->slug) {
                $event->slug = static::generateUniqueSlug($event->title);
            }
        });
    }

    protected static function generateUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base;
        $i = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = "{$base}-{$i}";
            $i++;
        }

        return $slug;
    }
}
