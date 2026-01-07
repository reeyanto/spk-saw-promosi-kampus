<?php

namespace App\Filament\Resources\Ranks\Pages;

use App\Models\Criteria;
use App\Models\Alternative;
use Filament\Actions\Action;
use Illuminate\Support\Facades\DB;
use Filament\Resources\Pages\ListRecords;
use App\Filament\Resources\Ranks\RankResource;
use Filament\Support\Icons\Heroicon;

class ListRanks extends ListRecords
{
    protected static string $resource = RankResource::class;

    protected function getHeaderActions(): array
    {
        return [
        Action::make('calculateSAW')
            ->label('Calculate SAW')
            ->icon(Heroicon::ArrowTrendingUp)
            ->requiresConfirmation()
            ->action(function () {
                $criterias = Criteria::all();

                // Ambil semua alternatif beserta nilai pivot
                $alternatives = Alternative::with('criterias')->get();

                // 1. Siapkan nilai max/min per kriteria
                $stats = [];

                foreach ($criterias as $criteria) {
                    $values = DB::table('alternative_criteria')
                        ->where('criteria_id', $criteria->id)
                        ->pluck('value');

                    $stats[$criteria->id] = [
                        'max' => $values->max(),
                        'min' => $values->min(),
                        'type' => $criteria->type,   // benefit / cost
                        'weight' => $criteria->weight,
                    ];
                }

                // 2. Hitung nilai preferensi setiap alternatif
                foreach ($alternatives as $alternative) {
                    $score = 0;

                    foreach ($alternative->criterias as $criteria) {
                        $value = $criteria->pivot->value;

                        $stat = $stats[$criteria->id];

                        // Normalisasi
                        if ($stat['type'] === 'benefit') {
                            $normalized = $value / $stat['max'];
                        } else { // cost
                            $normalized = $stat['min'] / $value;
                        }

                        // Perkalian bobot
                        $score += $normalized * $stat['weight'];
                    }

                    // Simpan ke tabel ranks
                    DB::table('ranks')->updateOrInsert(
                        ['alternative_id' => $alternative->id],
                        ['score' => $score]
                    );
                }
            }),
    ];
    }
}
