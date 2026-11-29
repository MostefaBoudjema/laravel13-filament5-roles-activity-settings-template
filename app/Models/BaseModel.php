<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

abstract class BaseModel extends Model
{
    use LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logAll()
            ->logOnlyDirty()
            ->dontSubmitEmptyLogs()
            ->setDescriptionForEvent(function (string $eventName): string {
                $modelName = class_basename(static::class);
                $label = $this->name ?? $this->title ?? $this->key ?? $this->email ?? "#{$this->getKey()}";

                return "{$modelName} ({$label}) was {$eventName}";
            });
    }
}
