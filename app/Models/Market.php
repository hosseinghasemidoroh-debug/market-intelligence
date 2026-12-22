<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Market extends Model
{
    protected $fillable = ['name', 'code', 'description', 'status'];

    public function relationships(): HasMany
    {
        return $this->hasMany(IndicatorRelationship::class);
    }
}
