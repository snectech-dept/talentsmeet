<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stream extends Model
{
    protected $fillable = ['name'];

    public function institutions()
    {
        return $this->hasMany(Institution::class);
    }
}
