<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description', 'is_starred'];

    protected $casts = [
        'is_starred' => 'boolean',
    ];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}

