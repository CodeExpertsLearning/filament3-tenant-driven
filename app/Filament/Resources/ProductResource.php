<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\RichEditor;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\ProductResource\RelationManagers\PhotosRelationManager;
use App\Filament\Resources\ProductResource\Pages\ListProducts;
use App\Filament\Resources\ProductResource\Pages\CreateProduct;
use App\Filament\Resources\ProductResource\Pages\EditProduct;
use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $modelLabel = 'Produto';

    protected static ?string $pluralModelLabel = 'Produtos';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-arrow-up-on-square-stack';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string | \UnitEnum | null $navigationGroup = 'Admin';

    protected static ?string $navigationLabel = 'Produtos';

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->columns(1)
            ->components([
                TextInput::make('name')
                    ->reactive()
                    ->afterStateUpdated(function ($state, Set $set) {
                        $state = str()->of($state)->slug();

                        $set('slug', $state);
                    })
                    ->debounce(600)
                    ->required(),
                Select::make('store_id')
                    ->relationship(
                        'store',
                        'name',
                        fn (Builder $query) =>
                        $query->whereRelation(
                            'tenant',
                            'tenant_id',
                            '=',
                            Filament::getTenant()->id
                        )
                    ),
                TextInput::make('description'),
                RichEditor::make('body')->required(),

                Section::make('Dados Complementares')
                    ->columns(2)->schema([

                        TextInput::make('price')->label('Preço')->required(),
                        Toggle::make('status')->required(),
                        TextInput::make('stock')->required(),
                        TextInput::make('slug')
                            ->required(),
                        Select::make('categories')
                            ->multiple()
                            ->relationship(
                                'categories',
                                'name',
                                fn (Builder $query, Get $get) =>
                                $query->whereRelation(
                                    'tenant',
                                    'tenant_id',
                                    '=',
                                    Filament::getTenant()->id
                                )
                                    ->whereRelation(
                                        'store',
                                        'store_id',
                                        '=',
                                        $get('store_id')
                                    )
                            ),

                    ])

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('name')
                    ->searchable()
                    ->label('Produto'),

                TextColumn::make('price')->money('BRL')->label('Preço'),
                TextColumn::make('created_at')->date('d/m/Y H:i:s')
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
            PhotosRelationManager::class
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListProducts::route('/'),
            'create' => CreateProduct::route('/create'),
            'edit' => EditProduct::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return self::getModel()::loadWithTenant()->count();
    }
}
