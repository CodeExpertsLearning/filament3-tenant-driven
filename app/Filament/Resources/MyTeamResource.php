<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\MyTeamResource\Pages\ListMyTeams;
use App\Filament\Resources\MyTeamResource\Pages\CreateMyTeam;
use App\Filament\Resources\MyTeamResource\Pages\EditMyTeam;
use App\Filament\Resources\MyTeamResource\Pages;
use App\Filament\Resources\MyTeamResource\RelationManagers;
use App\Models\MyTeam;
use App\Models\User;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Validation\Rules\Password;

class MyTeamResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $modelLabel = 'Membro';

    protected static ?string $pluralModelLabel = 'Membros';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static string | \UnitEnum | null $navigationGroup = 'Admin';

    protected static ?string $navigationLabel = 'Minha Equipe';

    protected static ?int $navigationSort = 6;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')->required(),
                TextInput::make('email')->email()->required(),
                TextInput::make('password')
                    ->password()
                    ->rule(Password::default()),
                TextInput::make('password_confirmation')
                    ->password()
                    ->same('password')
                    ->rule(Password::default()),
                Select::make('members')->relationship(
                    'tenants',
                    'name',
                    fn(Builder $query, Get $get) =>
                    $query->whereRelation(
                        'members',
                        'user_id',
                        '=',
                        auth()->id()
                    )
                )
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn(Builder $query) => $query->whereRelation('tenants', 'tenant_id', Filament::getTenant()->id))
            ->columns([
                TextColumn::make('id'),
                TextColumn::make('name'),
                TextColumn::make('created_at')->date('d/m/Y H:i:s'),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMyTeams::route('/'),
            'create' => CreateMyTeam::route('/create'),
            'edit' => EditMyTeam::route('/{record}/edit'),
        ];
    }
}
