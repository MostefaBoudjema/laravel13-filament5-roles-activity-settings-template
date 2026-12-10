<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commune extends Model
{
    protected $fillable = ['daira_id', 'code', 'name', 'price', 'duration'];

    protected $casts = [
        'price' => 'decimal:2',
        'duration' => 'integer',
    ];

    public function daira(): BelongsTo
    {
        return $this->belongsTo(Daira::class);
    }
}
