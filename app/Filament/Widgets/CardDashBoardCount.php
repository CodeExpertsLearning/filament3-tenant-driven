<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Widgets\Concerns\InteractsWithPageFilters;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class CardDashBoardCount extends BaseWidget
{
    use InteractsWithPageFilters;

    protected ?string $pollingInterval = null;

    protected static ?int $sort = 1;

    protected function getColumns(): int
    {
        return 2;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total de Clientes', User::loadWithTenant()->count()) // nos vamos pegar apenas os users Clientes
                //->chart([10, 250, 550])
                ->icon('heroicon-m-users')
                ->description('Clientes ao longo do ano'),
            //->descriptionIcon('heroicon-o-users')
            //->descriptionColor('success'),
            Stat::make('Total de Pedidos', $this->loadOrdersFiltersAndQuery()->count())
        ];
    }

    private function loadOrdersFiltersAndQuery()
    {
        return Order::loadWithTenant()
            ->when($this->pageFilters['store_id'], fn ($query) => $query->whereStoreId($this->pageFilters['store_id']))
            ->when($this->pageFilters['startDate'], fn ($query) => $query->whereCreatedAt('>', $this->pageFilters['startDate']))
            ->when($this->pageFilters['endDate'], fn ($query) => $query->whereCreatedAt('<', $this->pageFilters['endDate']));
    }
}
