<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Client;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SurveySummary extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Responses', Client::count()),
            Stat::make('Inquiries', Client::where('choice', 'Inquiries')->count()),
            Stat::make('Services', Client::where('choice', 'Services')->count()),
            Stat::make('Average Age', round(Client::avg('age'), 1) ?? 0),
        ];
    }
}
