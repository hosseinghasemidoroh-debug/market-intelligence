<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IndicatorRelationship extends Model
{
    protected $fillable = [
        'market_id', 'indicator_id', 'coefficient', 'direction', 'strength',
        'time_horizon', 'resolution_mode', 'priority', 'rationale', 'status',
        'valid_from', 'valid_until', 'created_by',
    ];

    protected $casts = [
        'coefficient' => 'decimal:4',
        'priority' => 'integer',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
    ];

    public function market(): BelongsTo
    {
        return $this->belongsTo(Market::class);
    }

    public function indicator(): BelongsTo
    {
        return $this->belongsTo(Indicator::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
