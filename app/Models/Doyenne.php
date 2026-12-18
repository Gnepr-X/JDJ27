<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doyenne extends Model
{
    protected $fillable = ['name'];

    public function paroisses(): HasMany
    {
        return $this->hasMany(Paroisse::class);
    }

    public function pilgrims(): HasMany
    {
        return $this->hasMany(Pilgrim::class);
    }
}