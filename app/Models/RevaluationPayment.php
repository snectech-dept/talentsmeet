<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RevaluationPayment extends Model
{
    protected $fillable = ['application_id', 'amount', 'status', 'reference', 'paid_at'];
    protected $casts = ['paid_at' => 'datetime'];
    public function application(): BelongsTo { return $this->belongsTo(RevaluationApplication::class, 'application_id'); }
}
