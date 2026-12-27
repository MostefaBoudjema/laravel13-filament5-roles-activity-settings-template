<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Wilaya extends Model
{
    use HasLocalizedName;

    protected $fillable = ['code', 'name', 'is_active'];

    protected $casts = [
        'name' => 'array',
        'is_active' => 'boolean',
    ];

    public function dairas(): HasMany
    {
        return $this->hasMany(Daira::class);
    }

    public function communes(): HasManyThrough
    {
        return $this->hasManyThrough(Commune::class, Daira::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
