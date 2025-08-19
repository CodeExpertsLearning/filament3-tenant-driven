<?php

namespace App\Filament\Resources\MyTeams\Pages;

use App\Filament\Resources\MyTeams\MyTeamResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMyTeam extends CreateRecord
{
    protected static string $resource = MyTeamResource::class;
}
