<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commune extends Model
{
    use HasLocalizedName;

    protected $fillable = ['daira_id', 'code', 'name', 'latitude', 'longitude', 'price', 'duration', 'is_active'];

    protected $casts = [
        'name' => 'array',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:9',
        'price' => 'decimal:2',
        'duration' => 'integer',
        'is_active' => 'boolean',
    ];

    public function daira(): BelongsTo
    {
        return $this->belongsTo(Daira::class);
    }
}
