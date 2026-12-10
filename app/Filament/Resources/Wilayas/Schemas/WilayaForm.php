<?php

namespace App\Filament\Resources\Wilayas\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class WilayaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->schema([
                TextInput::make('code')->label(__('Code'))->required()->maxLength(4)->unique(ignoreRecord: true),
                TextInput::make('name.fr')->label(__('Name (FR)'))->required(),
                TextInput::make('name.ar')->label(__('Name (AR)')),
                TextInput::make('name.en')->label(__('Name (EN)')),
                Toggle::make('is_active')->label(__('Active'))->default(true),
            ]),
        ]);
    }
}
