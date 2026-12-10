<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Daira extends Model
{
    use HasLocalizedName;
    protected $fillable = ['wilaya_id', 'code', 'name'];

    protected $casts = [
        'name' => 'array',
    ];

    public function wilaya(): BelongsTo
    {
        return $this->belongsTo(Wilaya::class);
    }

    public function communes(): HasMany
    {
        return $this->hasMany(Commune::class);
    }
}
