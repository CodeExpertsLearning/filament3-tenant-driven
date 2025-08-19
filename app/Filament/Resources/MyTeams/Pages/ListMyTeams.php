<?php

namespace App\Filament\Resources\MyTeams\Pages;

use Filament\Actions\CreateAction;
use App\Filament\Resources\MyTeams\MyTeamResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListMyTeams extends ListRecords
{
    protected static string $resource = MyTeamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
