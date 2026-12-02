<?php

namespace App\Filament\DeskWidgets;

use App\Models\MindCheck;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Mind', (string) MindCheck::query()->count())
                ->description('Mindcheck records')
                ->color('primary'),
        ];
    }
}
