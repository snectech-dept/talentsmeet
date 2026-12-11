<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Setting;

class Event extends Model
{
    protected $fillable = [
        'created_by',
        'name',
        'description',
        'poster',
        'date',
        'time',
        'max_participants',
        'starred_max_participants',
        'duration',
        'status',
        'points_master_id',
        'event_mode',
    ];

    protected $casts = [
        'date' => 'date',
        // 'time' => 'datetime:H:i', // optional if you use time as a full datetime column
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_event', 'event_id', 'category_id')
            ->withTimestamps();
    }

    public function streams()
    {
        return $this->belongsToMany(Stream::class, 'event_stream', 'event_id', 'stream_id')
            ->withTimestamps();
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function rules()
    {
        return $this->hasMany(EventRule::class);
    }
    public function venues()
    {
        return $this->hasMany(EventVenue::class);
    }
    public function eligibilities()
    {
        return $this->hasMany(EventEligibility::class);
    }
    public function eventJudges()
    {
        return $this->hasMany(EventJudge::class);
    }

    public function judges()
    {
        return $this->belongsToMany(Judge::class, 'event_judges', 'event_id', 'judge_id');
    }

    public function pointsCategory()
    {
        return $this->belongsTo(PointsMaster::class, 'points_master_id');
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }
    public function result()
    {
        return $this->hasOne(Result::class);
    }
    public function coordinators()
    {
        return $this->belongsToMany(Coordinator::class, 'event_coordinators', 'event_id', 'coordinator_id')
            ->withTimestamps();
    }

    /**
     * Scope query to events available for a specific stream.
     * Events with no linked streams are available to all streams.
     */
    public function scopeForStream($query, $streamId = null)
    {
        return $query->where(function ($q) use ($streamId) {
            $q->doesntHave('streams'); // No streams linked => open to all
            if ($streamId) {
                $q->orWhereHas('streams', function ($sq) use ($streamId) {
                    $sq->where('streams.id', $streamId);
                });
            }
        });
    }

    /**
     * Scope query to events available for a specific institution.
     */
    public function scopeForInstitution($query, $institution = null)
    {
        $streamId = $institution ? $institution->stream_id : null;
        return $query->forStream($streamId);
    }

    /**
     * Check if this event is accessible by a given institution.
     */
    public function isAccessibleByInstitution($institution): bool
    {
        // If event has no streams attached, it's open to all streams
        if ($this->streams->isEmpty()) {
            return true;
        }

        if (!$institution || is_null($institution->stream_id)) {
            return false;
        }

        return $this->streams->contains('id', $institution->stream_id);
    }

    /**
     * Check if registration is open for this event based on status and mode toggle.
     */
    public function isRegistrationOpen(): bool
    {
        if ($this->status !== 'upcoming') {
            return false;
        }

        return $this->isModeRegistrationOpen();
    }

    /**
     * Check if the event mode (stage or non-stage) has registration enabled in settings.
     */
    public function isModeRegistrationOpen(): bool
    {
        if ($this->event_mode === 'stage') {
            return Setting::isStageRegistrationOpen();
        }

        if ($this->event_mode === 'non-stage') {
            return Setting::isNonStageRegistrationOpen();
        }

        return true;
    }

    /**
     * Check if this event is a General event (open to all categories/sections).
     * Events with no categories or with a category named 'GENERAL' are considered general.
     */
    public function isGeneral(): bool
    {
        if ($this->categories->isEmpty()) {
            return true;
        }

        return $this->categories->contains(function ($cat) {
            return strtoupper(trim($cat->name ?? '')) === 'GENERAL';
        });
    }

    /**
     * Check if a student is eligible for this event based on category.
     */
    public function isStudentEligible(?Student $student): bool
    {
        if (!$student) {
            return false;
        }

        if ($this->isGeneral()) {
            return true;
        }

        return $this->categories->contains('id', $student->category_id);
    }

    /**
     * Check if this event includes any starred section.
     */
    public function hasStarredSection(): bool
    {
        return $this->categories->contains('is_starred', true);
    }

    /**
     * Check if this event includes any normal (non-starred) section.
     */
    public function hasNormalSection(): bool
    {
        return $this->categories->contains('is_starred', false);
    }

    /**
     * Get the max participants limit applicable to a given student's section.
     * Returns null if unlimited.
     */
    public function getMaxParticipantsForStudent(Student $student): ?int
    {
        $studentSectionIsStarred = (bool) ($student->category?->is_starred ?? false);

        if ($studentSectionIsStarred && $this->hasStarredSection()) {
            return $this->starred_max_participants;
        }

        return $this->max_participants;
    }

    /**
     * Check if the student's institution has reached the max participants limit
     * for the student's section in this event.
     */
    public function hasReachedMaxParticipantsForStudent(Student $student, ?string &$errorMessage = null): bool
    {
        $limit = $this->getMaxParticipantsForStudent($student);

        if (is_null($limit)) {
            return false;
        }

        $currentCount = EventParticipant::where('event_id', $this->id)
            ->where('institution_id', $student->institution_id)
            ->whereHas('student', function ($q) use ($student) {
                $q->where('category_id', $student->category_id);
            })
            ->count();

        if ($currentCount >= $limit) {
            $sectionName = $student->category?->name ?? 'this section';
            $errorMessage = "Maximum participants limit ({$limit}) reached for section {$sectionName} in this event.";
            return true;
        }

        return false;
    }
}
