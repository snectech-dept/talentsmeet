<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Judge extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'email',
        'contact_number',
        'designation',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function assignedEvents()
    {
        return $this->hasMany(EventJudge::class, 'judge_id');
    }
}
