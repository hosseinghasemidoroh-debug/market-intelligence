<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Indicator extends Model
{
    protected $fillable = ['name', 'code', 'data_type', 'unit', 'description', 'status'];

    public function relationships(): HasMany
    {
        return $this->hasMany(IndicatorRelationship::class);
    }
}
