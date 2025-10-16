<?php

namespace App\Filament\Widgets;

use App\Models\Subscriber;
use Filament\Widgets\ChartWidget;

class SubscribersChartWidget extends ChartWidget
{
    protected ?string $heading = 'Android vs Apple Competition';
    // protected int|string|array $columnSpan = 'full';
    protected static ?int $height = 250;

    protected function getData(): array
    {
        $android = Subscriber::where('source', 'android')->count();
        $apple   = Subscriber::where('source', 'apple')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Subscribers',
                    'data' => [$android, $apple],
                    'backgroundColor' => ['#22c55e', '#3b82f6'], // Android green, Apple blue
                    'borderColor' => '#fff',
                    'borderWidth' => 2,
                ],
            ],
            'labels' => ['Android', 'Apple'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
