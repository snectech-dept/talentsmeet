<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Student extends Model
{
    use HasFactory;

    public const MAX_STAGE_EVENTS = 4;
    public const MAX_NON_STAGE_EVENTS = 5;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'user_id',
        'institution_id',
        'profile_photo',
        'chest_no',
        'qr_token',
        'category_id'
    ];

    protected static function booted(): void
    {
        static::creating(function (Student $student) {
            if (empty($student->qr_token)) {
                $student->qr_token = (string) Str::uuid();
            }
        });
    }

    /**
     * Ensure the student has a persisted unique QR token (auto-generates for legacy rows).
     */
    public function ensureQrToken(): string
    {
        if (empty($this->qr_token)) {
            $this->qr_token = (string) Str::uuid();
            $this->save();
        }

        return $this->qr_token;
    }

    /**
     * Get the public scan URL for this student's stage pass QR code.
     */
    public function getStagePassUrl(): string
    {
        return route('stage-pass.show', $this->ensureQrToken());
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function institution()
    {
        return $this->belongsTo(Institution::class);
    }

    public function participations()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get count of registered stage events (excluding general events).
     */
    public function getRegisteredStageCount(): int
    {
        $participations = $this->relationLoaded('participations')
            ? $this->participations
            : $this->participations()->with('event.categories')->get();

        return $participations->filter(function ($p) {
            return $p->event && $p->event->event_mode === 'stage' && !$p->event->isGeneral();
        })->count();
    }

    /**
     * Get count of registered off-stage / non-stage events (excluding general events).
     */
    public function getRegisteredNonStageCount(): int
    {
        $participations = $this->relationLoaded('participations')
            ? $this->participations
            : $this->participations()->with('event.categories')->get();

        return $participations->filter(function ($p) {
            return $p->event && $p->event->event_mode === 'non-stage' && !$p->event->isGeneral();
        })->count();
    }

    /**
     * Get count of registered general events.
     */
    public function getRegisteredGeneralCount(): int
    {
        $participations = $this->relationLoaded('participations')
            ? $this->participations
            : $this->participations()->with('event.categories')->get();

        return $participations->filter(function ($p) {
            return $p->event && $p->event->isGeneral();
        })->count();
    }

    /**
     * Check if student can register for a given event under the program limits.
     * Rule: Max 4 stage programs, max 5 off-stage programs, no limit for general events.
     */
    public function canRegisterForEvent(Event $event, ?string &$errorMessage = null): bool
    {
        // General events have no limit
        if ($event->isGeneral()) {
            return true;
        }

        // Stage programs limit (Max 4)
        if ($event->event_mode === 'stage') {
            $currentCount = $this->getRegisteredStageCount();
            if ($currentCount >= self::MAX_STAGE_EVENTS) {
                $errorMessage = "Student has already reached the maximum limit of " . self::MAX_STAGE_EVENTS . " stage programs.";
                return false;
            }
        }

        // Off-stage (non-stage) programs limit (Max 5)
        if ($event->event_mode === 'non-stage') {
            $currentCount = $this->getRegisteredNonStageCount();
            if ($currentCount >= self::MAX_NON_STAGE_EVENTS) {
                $errorMessage = "Student has already reached the maximum limit of " . self::MAX_NON_STAGE_EVENTS . " off-stage programs.";
                return false;
            }
        }

        return true;
    }
}
