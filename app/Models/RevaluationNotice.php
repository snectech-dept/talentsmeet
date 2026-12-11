<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevaluationNotice extends Model
{
    protected $fillable = ['institution_id', 'application_id', 'title', 'body', 'published_at', 'read_at'];
    protected $casts = ['published_at' => 'datetime', 'read_at' => 'datetime'];
    public function institution(): BelongsTo { return $this->belongsTo(Institution::class); }
    public function application(): BelongsTo { return $this->belongsTo(RevaluationApplication::class, 'application_id'); }
}
