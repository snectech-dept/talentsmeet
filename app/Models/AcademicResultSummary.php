<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicResultSummary extends Model
{
    protected $fillable = ['exam_id', 'student_id', 'institution_id', 'grand_total', 'grand_max', 'percentage', 'grade', 'grade_point'];

    public function exam(): BelongsTo { return $this->belongsTo(AcademicExam::class, 'exam_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function institution(): BelongsTo { return $this->belongsTo(Institution::class); }
}
