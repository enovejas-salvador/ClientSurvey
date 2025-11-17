<?php

namespace App\Filament\Admin\Widgets;

use App\Models\Client;
use Filament\Widgets\ChartWidget;

class GenderPieChart extends ChartWidget
{
    protected ?string $heading = 'Gender Pie Chart';

    protected function getData(): array
    {
        // ✅ Get the gender counts first
        $male = Client::where('sex', 'Male')->count();
        $female = Client::where('sex', 'Female')->count();

        // ✅ Return chart data properly
        return [
            'datasets' => [
                [
                    'label' => 'Gender Count',
                    'data' => [$male, $female],
                    'backgroundColor' => ['#3B82F6', '#F472B6'], // blue, pink
                ],
            ],
            'labels' => ['Male', 'Female'],
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }

    public function getColumnSpan(): int|string|array
    {
        return 1;
    }

    protected function getOptions(): array
    {
        return [
            'maintainAspectRatio' => false,
            'aspectRatio' => 1,
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                ],
            ],
        ];
    }
}
