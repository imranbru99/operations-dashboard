<?php

namespace App\Filament\DeskWidgets;

use App\Models\OpsPulse;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Ops', (string) OpsPulse::query()->count())
                ->description('Opspulse records')
                ->color('primary'),
        ];
    }
}
