<?php

namespace App\Models;

use App\Models\Concerns\HasLocalizedName;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Commune extends Model
{
    use HasLocalizedName;
    protected $fillable = ['daira_id', 'code', 'name', 'price', 'duration'];

    protected $casts = [
        'name' => 'array',
        'price' => 'decimal:2',
        'duration' => 'integer',
    ];

    public function daira(): BelongsTo
    {
        return $this->belongsTo(Daira::class);
    }
}
