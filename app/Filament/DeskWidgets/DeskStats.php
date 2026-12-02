<?php

namespace App\Filament\DeskWidgets;

use App\Models\LedgerLine;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DeskStats extends BaseWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Ledger', (string) LedgerLine::query()->count())
                ->description('Ledgerline records')
                ->color('primary'),
        ];
    }
}
