<?php

namespace App\Filament\Resources\Settings\Pages;

use App\Filament\Pages\BaseEditRecord;
use App\Filament\Resources\Settings\SettingResource;
use Filament\Actions;

class EditSetting extends BaseEditRecord
{
    protected static string $resource = SettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // Actions\DeleteAction::make(),
        ];
    }
protected function mutateFormDataBeforeFill(array $data): array
{
    $value = $data['value'] ?? null;

    match ($data['type'] ?? 'text') {
        'boolean' => $data['value_boolean'] = filter_var($value, FILTER_VALIDATE_BOOLEAN),
        'image'   => $data['value_image']   = $value,
        default   => $data['value_text']    = $value,
    };

    return $data;
}

protected function mutateFormDataBeforeSave(array $data): array
{
    $type = $data['type'] ?? $this->record->type;

    // Non-editable settings: fields are disabled, so don't touch the stored value.
    if (! $this->record->editable) {
        unset($data['value_text'], $data['value_image'], $data['value_boolean']);

        return $data;
    }

    $data['value'] = match ($type) {
        'boolean' => ! empty($data['value_boolean']) ? '1' : '0',
        'image'   => $data['value_image'] ?? null,
        default   => $data['value_text'] ?? null,
    };

    unset($data['value_text'], $data['value_image'], $data['value_boolean']);

    return $data;
}
}
