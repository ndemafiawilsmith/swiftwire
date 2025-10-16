<?php

namespace App\Filament\Widgets;

use App\Models\Subscriber;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class SubscribersStatsWidget extends BaseWidget
{
    protected ?string $heading = 'Subscribers Overview';
    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $android = Subscriber::where('source', 'android')->count();
        $apple   = Subscriber::where('source', 'apple')->count();
        $total   = $android + $apple;

        return [
            Stat::make('Android Users', $android)
                ->description('Subscribers on Android')
                ->icon('heroicon-o-device-phone-mobile')
                ->color('success'),

            Stat::make('Apple Users', $apple)
                ->description('Subscribers on Apple')
                ->icon('heroicon-o-device-phone-mobile')
                ->color('info'),

            Stat::make('Total Subscribers', $total)
                ->description('All platform users')
                ->icon('heroicon-o-user-group')
                ->color('primary'),
        ];
    }
}
