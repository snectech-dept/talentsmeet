<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'first',
        'second',
        'third',
    ];

    protected $casts = [
        'first' => 'array',
        'second' => 'array',
        'third' => 'array',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}
