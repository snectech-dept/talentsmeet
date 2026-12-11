<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicExamSubject extends Model
{
    protected $fillable = ['exam_id', 'subject_id', 'programme_id', 'semester', 'paper_type', 'theory_max_marks', 'internal_max_marks', 'revaluation_open'];

    protected $casts = ['revaluation_open' => 'boolean'];

    public function exam(): BelongsTo { return $this->belongsTo(AcademicExam::class, 'exam_id'); }
    public function subject(): BelongsTo { return $this->belongsTo(AcademicSubject::class, 'subject_id'); }
    public function programme(): BelongsTo { return $this->belongsTo(AcademicProgramme::class, 'programme_id'); }
    public function marks(): HasMany { return $this->hasMany(AcademicMark::class, 'exam_subject_id'); }
    public function applications(): HasMany { return $this->hasMany(RevaluationApplication::class, 'exam_subject_id'); }
}
