<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AcademicProgramme extends Model
{
    protected $fillable = ['name', 'code'];

    public function exams(): HasMany
    {
        return $this->hasMany(AcademicExam::class, 'programme_id');
    }

    public function examSubjects(): HasMany
    {
        return $this->hasMany(AcademicExamSubject::class, 'programme_id');
    }
}
