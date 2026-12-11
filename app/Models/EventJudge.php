<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventJudge extends Model
{
    use HasFactory;

    protected $fillable = ['event_id', 'judge_id', 'user_id'];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function judge()
    {
        return $this->belongsTo(Judge::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
