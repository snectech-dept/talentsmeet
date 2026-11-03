<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Relations\Pivot;

class EventCoordinator extends Pivot
{
    protected $table = 'event_coordinators';
    protected $fillable = ['event_id', 'coordinator_id', 'user_id'];
    public $incrementing = true;
    public $timestamps = true;
}
