<?php

namespace App\Filament\Admin\Pages;

use App\Filament\Admin\Widgets\GenderPieChart;
use App\Filament\Admin\Widgets\SurveySummary;
use Filament\Pages\Page;

class Dashboard extends Page
{
    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-home';

    protected static ?string $title = 'Dashboard';

    protected string $view = 'filament.admin.pages.dashboard';

    public function getHeaderWidgets(): array
    {
        return [
            SurveySummary::class,
            GenderPieChart::class,
        ];
    }
}
