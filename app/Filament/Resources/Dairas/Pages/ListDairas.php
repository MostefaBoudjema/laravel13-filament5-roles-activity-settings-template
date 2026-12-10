<?php

namespace App\Filament\Resources\Dairas\Pages;

use App\Filament\Resources\Dairas\DairaResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListDairas extends ListRecords
{
    protected static string $resource = DairaResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
