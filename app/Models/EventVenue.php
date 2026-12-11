<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class EventVenue extends Model {
    protected $fillable = ['event_id','name','address','capacity'];
    public function event(){ return $this->belongsTo(Event::class); }
}
