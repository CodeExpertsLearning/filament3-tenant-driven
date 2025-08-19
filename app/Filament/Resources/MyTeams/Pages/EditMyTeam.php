<?php

namespace App\Filament\Resources\MyTeams\Pages;

use Filament\Actions\DeleteAction;
use App\Filament\Resources\MyTeams\MyTeamResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMyTeam extends EditRecord
{
    protected static string $resource = MyTeamResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
