<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class RevaluationApplication extends Model
{
    protected $fillable = ['exam_id', 'exam_subject_id', 'student_id', 'institution_id', 'programme_id', 'semester', 'old_te_marks', 'old_total_marks', 'new_te_marks', 'new_total_marks', 'increased_percentage', 'fee_amount', 'payment_status', 'status', 'refund_eligible', 'refund_status', 'evaluated_at', 'result_published_at'];

    protected $casts = ['refund_eligible' => 'boolean', 'evaluated_at' => 'datetime', 'result_published_at' => 'datetime'];

    public function exam(): BelongsTo { return $this->belongsTo(AcademicExam::class, 'exam_id'); }
    public function examSubject(): BelongsTo { return $this->belongsTo(AcademicExamSubject::class, 'exam_subject_id'); }
    public function student(): BelongsTo { return $this->belongsTo(Student::class); }
    public function institution(): BelongsTo { return $this->belongsTo(Institution::class); }
    public function programme(): BelongsTo { return $this->belongsTo(AcademicProgramme::class, 'programme_id'); }
    public function payments(): HasMany { return $this->hasMany(RevaluationPayment::class, 'application_id'); }
    public function entries(): HasMany { return $this->hasMany(RevaluationEntry::class, 'application_id'); }
    public function refund(): HasOne { return $this->hasOne(RevaluationRefund::class, 'application_id'); }
}
