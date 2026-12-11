<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevaluationEntry extends Model
{
    protected $fillable = ['application_id', 'entered_by', 'te_marks'];
    public function application(): BelongsTo { return $this->belongsTo(RevaluationApplication::class, 'application_id'); }
    public function enteredBy(): BelongsTo { return $this->belongsTo(User::class, 'entered_by'); }
}
