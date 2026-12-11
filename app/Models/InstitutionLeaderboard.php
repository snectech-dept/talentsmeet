<?php

// app/Models/InstitutionLeaderboard.php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InstitutionLeaderboard extends Model
{
    protected $table = 'institution_leaderboard';
    protected $fillable = ['institution_id', 'total_points'];
    // app/Models/InstitutionLeaderboard.php
    public function institution()
    {
        return $this->belongsTo(\App\Models\Institution::class, 'institution_id');
    }

}

