<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Coordinator extends Model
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

    public function events()
    {
        // many coordinators per event via event_coordinators pivot
        return $this->belongsToMany(Event::class, 'event_coordinators', 'coordinator_id', 'event_id')
                    ->withTimestamps()
                    ->using(EventCoordinator::class);
    }
}
