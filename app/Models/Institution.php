<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Institution extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'code',
        'email',
        'address',
        'contact_number',
        'is_approved',
        'user_id',
        'stream_id',
        'district',
        'affiliation_number',
        'postal_address',
        'principal_name',
        'principal_contact',
        'vice_principal_name',
        'vice_principal_contact',
        'office_incharge_name',
        'office_incharge_contact',
    ];


    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function students()
    {
        return $this->hasMany(Student::class, 'institution_id');
    }

    public function participants()
    {
        return $this->hasMany(EventParticipant::class);
    }

    public function stream()
    {
        return $this->belongsTo(Stream::class);
    }

    public function revaluationApplications()
    {
        return $this->hasMany(RevaluationApplication::class);
    }

    public function revaluationRefunds()
    {
        return $this->hasMany(RevaluationRefund::class);
    }

    public function revaluationNotices()
    {
        return $this->hasMany(RevaluationNotice::class);
    }

}
