<?php

namespace App\Filament\Resources\Alternatives\Pages;

use App\Filament\Resources\Alternatives\AlternativeResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditAlternative extends EditRecord
{
    protected static string $resource = AlternativeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeFill(array $data): array
    {
        $criteriaValues = $this->record
            ->criterias()
            ->pluck('alternative_criteria.value', 'criterias.id')
            ->toArray();

        $data['criteria_values'] = $criteriaValues;

        return $data;
    }

    protected function afterSave(): void
    {
        $criteriaValues = $this->data['criteria_values'] ?? [];

        // sync agar update, bukan nambah
        $syncData = [];

        foreach ($criteriaValues as $criteriaId => $value) {
            $syncData[$criteriaId] = ['value' => $value];
        }

        $this->record->criterias()->sync($syncData);
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
