<?php

namespace App\Filament\DeskWidgets;

use App\Models\CourseNote;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Course', (string) CourseNote::query()->count())
                ->description('Coursenote records')
                ->color('primary'),
        ];
    }
}
