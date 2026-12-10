<?php

namespace App\Filament\Resources\Wilayas\Pages;

use App\Filament\Pages\BaseEditRecord;
use App\Filament\Resources\Wilayas\WilayaResource;
use Filament\Actions\DeleteAction;

class EditWilaya extends BaseEditRecord
{
    protected static string $resource = WilayaResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
