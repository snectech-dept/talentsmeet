<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PointsMaster extends Model
{
    use HasFactory;

    protected $fillable = [
        'point_category',
        'first',
        'second',
        'third',
        'participation',
    ];
}
