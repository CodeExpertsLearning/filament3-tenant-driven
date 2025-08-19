<?php

namespace App\Filament\Pages;

use Filament\Schemas\Schema;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\DatePicker;
use App\Models\Store;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Pages\Dashboard as DashboardFilament;
use Filament\Pages\Dashboard\Concerns\HasFiltersForm;

class Dashboard extends DashboardFilament
{
    use HasFiltersForm;

    public function filtersForm(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('store_id')->options(
                fn() => Store::whereRelation('tenant', 'tenant_id', Filament::getTenant()->id)->pluck('name', 'id')
            ),
            DatePicker::make('startDate'),
            DatePicker::make('endDate')

        ]);
    }
}
