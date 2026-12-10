<?php

namespace App\Filament\Resources\Dairas\Pages;

use App\Filament\Pages\BaseEditRecord;
use App\Filament\Resources\Dairas\DairaResource;
use Filament\Actions\DeleteAction;

class EditDaira extends BaseEditRecord
{
    protected static string $resource = DairaResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
