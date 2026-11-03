<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CategoryLeaderboard extends Model
{
    protected $table = 'category_leaderboard';

    protected $fillable = [
        'category_name',
        'institution_id',
        'total_points',
    ];

    public function institution()
    {
        return $this->belongsTo(Institution::class, 'institution_id');
    }
}
