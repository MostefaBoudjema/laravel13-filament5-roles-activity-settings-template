<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Daira extends Model
{
    protected $fillable = ['wilaya_id', 'code', 'name'];

    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function communes(): HasMany
    {
        return $this->hasMany(Commune::class);
    }
}
