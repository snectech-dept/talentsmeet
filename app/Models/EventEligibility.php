<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EventEligibility extends Model {
    protected $fillable = ['event_id','type','details'];
    public function event(){ return $this->belongsTo(Event::class); }
}

