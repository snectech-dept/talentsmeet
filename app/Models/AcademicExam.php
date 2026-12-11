<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicExam extends Model
{
    protected $fillable = ['name', 'code', 'programme_id', 'semester', 'status', 'revaluation_published_at'];

    protected $casts = ['revaluation_published_at' => 'datetime'];

    public function programme(): BelongsTo
    {
        return $this->belongsTo(AcademicProgramme::class, 'programme_id');
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(AcademicExamSubject::class, 'exam_id');
    }

    public function marks(): HasMany
    {
        return $this->hasMany(AcademicMark::class, 'exam_id');
    }

    public function revaluationApplications(): HasMany
    {
        return $this->hasMany(RevaluationApplication::class, 'exam_id');
    }
}
