<?php

namespace App\Filament\Widgets;

use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Criteria', \App\Models\Criteria::count())
                ->icon(Heroicon::OutlinedRectangleStack)
                ->description('All defined criteria'),

            Stat::make('Total Alternatives', \App\Models\Alternative::count())
                ->icon(Heroicon::AcademicCap)
                ->description('All evaluated alternatives'),
        ];
    }

    protected function getColumns(): int|array|null
    {
        return 2;
    }
}
