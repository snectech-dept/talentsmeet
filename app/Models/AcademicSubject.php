<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicSubject extends Model
{
    protected $fillable = ['code', 'name', 'paper_type', 'theory_max_marks', 'internal_max_marks'];

    public function examSubjects(): HasMany
    {
        return $this->hasMany(AcademicExamSubject::class, 'subject_id');
    }
}
