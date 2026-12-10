<?php

namespace App\Filament\Resources\Communes\Pages;

use App\Filament\Pages\BaseEditRecord;
use App\Filament\Resources\Communes\CommuneResource;
use Filament\Actions\DeleteAction;

class EditCommune extends BaseEditRecord
{
    protected static string $resource = CommuneResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
