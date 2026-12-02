<?php

namespace App\Filament\DeskWidgets;

use App\Models\ClientBill;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Billing', (string) ClientBill::query()->count())
                ->description('Billclient records')
                ->color('primary'),
        ];
    }
}
