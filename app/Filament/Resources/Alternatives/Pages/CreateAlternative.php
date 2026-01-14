<?php

namespace App\Filament\Resources\Alternatives\Pages;

use App\Models\Alternative;
use Filament\Resources\Pages\CreateRecord;
use App\Filament\Resources\Alternatives\AlternativeResource;

class CreateAlternative extends CreateRecord
{
    protected static string $resource = AlternativeResource::class;

    protected function handleRecordCreation(array $data): Alternative
    {
        $criteriaValues = $data['criteria_values'];
        unset($data['criteria_values']);

        $alternative = Alternative::create($data);

        foreach ($criteriaValues as $criteriaId => $value) {
            $alternative->criterias()->attach($criteriaId, [
                'value' => $value,
            ]);
        }

        return $alternative;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
