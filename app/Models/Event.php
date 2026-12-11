<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Event extends Model {
    protected $fillable = [
        'created_by','name','description','poster',
        'date','time','max_participants','duration','status','points_master_id','event_mode',
    ];
    protected $casts = [
        'date' => 'date',
        // 'time' => 'datetime:H:i', // optional if you use time as a full datetime column
    ];

    public function categories()
    {
        return $this->belongsToMany(Category::class, 'category_event', 'event_id', 'category_id')
                    ->withTimestamps();
    }

    public function creator(){ return $this->belongsTo(User::class,'created_by'); }

    public function rules(){ return $this->hasMany(EventRule::class); }
    public function venues(){ return $this->hasMany(EventVenue::class); }
    public function eligibilities(){ return $this->hasMany(EventEligibility::class); }
    public function eventJudges()
    {
        return $this->hasMany(EventJudge::class);
    }

    public function judges()
    {
        return $this->belongsToMany(Judge::class, 'event_judges', 'event_id', 'judge_id');
    }

    public function pointsCategory()
    {
        return $this->belongsTo(PointsMaster::class, 'points_master_id');
    }
    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }
    public function result()
    {
        return $this->hasOne(Result::class);
    }
    public function coordinators()
    {
        return $this->belongsToMany(Coordinator::class, 'event_coordinators', 'event_id', 'coordinator_id')
                    ->withTimestamps();
    }

}
