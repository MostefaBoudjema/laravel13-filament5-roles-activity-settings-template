<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilaya extends Model
{
    protected $fillable = ['code', 'name'];

    public function dairas(): HasMany
    {
        return $this->hasMany(Daira::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
