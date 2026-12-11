<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AcademicMark extends Model
{
    protected $fillable = ['exam_id', 'exam_subject_id', 'student_id', 'institution_id', 'ce_marks', 'te_marks', 'total_marks', 'grade', 'grade_point'];

    public function exam(): BelongsTo { return $this->belongsTo(AcademicExam::class, 'exam_id'); }
    public function examSubject(): BelongsTo { return $this->belongsTo(AcademicExamSubject::class, 'exam_subject_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function institution(): BelongsTo { return $this->belongsTo(Institution::class); }
    public function subject(): BelongsTo { return $this->examSubject()->with('subject'); }
}
