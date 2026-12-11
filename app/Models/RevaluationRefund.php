<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevaluationRefund extends Model
{
    protected $fillable = ['application_id', 'institution_id', 'amount', 'status', 'processed_at'];
    protected $casts = ['processed_at' => 'datetime'];
    public function application(): BelongsTo { return $this->belongsTo(RevaluationApplication::class, 'application_id'); }
    public function institution(): BelongsTo { return $this->belongsTo(Institution::class); }
}
