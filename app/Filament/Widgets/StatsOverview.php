<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Trabajos de Grado', \App\Models\TrabajoGrado::count())
                ->description('Total registrados')
                ->icon('heroicon-o-document-text'),

            Stat::make('Revisiones', \App\Models\Revision::count())
                ->description('Total registradas')
                ->icon('heroicon-o-clipboard-document-check'),

            Stat::make('Usuarios', \App\Models\User::count())
                ->description('Usuarios del sistema')
                ->icon('heroicon-o-users'),
        ];
    }
}