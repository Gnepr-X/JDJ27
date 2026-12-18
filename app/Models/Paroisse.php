<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paroisse extends Model
{
    protected $fillable = ['doyenne_id', 'name'];

    public function doyenne(): BelongsTo
    {
        return $this->belongsTo(Doyenne::class);
    }

    public function pilgrims(): HasMany
    {
        return $this->hasMany(Pilgrim::class);
    }
}