<?php

namespace App\Filament\Resources;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Utilities\Set;
use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Forms\Components\DatePicker;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use App\Filament\Resources\OrderResource\Pages\ListOrders;
use App\Filament\Resources\OrderResource\Pages\CreateOrder;
use App\Filament\Resources\OrderResource\Pages\EditOrder;
use App\Filament\Resources\OrderResource\Pages;
use App\Filament\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static string | \UnitEnum | null $navigationGroup = 'Admin';

    protected static ?string $navigationLabel = 'Pedidos';

    protected static ?int $navigationSort = 4;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make([
                    Select::make('store_id')
                        ->relationship('store', 'name', fn (Builder $query) =>
                        $query->whereRelation(
                            'tenant',
                            'tenant_id',
                            '=',
                            Filament::getTenant()->id
                        )),
                    Select::make('user_id')
                        ->relationship(
                            'user',
                            'name',
                            fn (Builder $query, Get $get) =>
                            $query->whereRelation(
                                'tenant',
                                'tenant_id',
                                '=',
                                Filament::getTenant()->id
                            )->whereRelation(
                                'store',
                                'store_id',
                                '=',
                                $get('store_id')
                            )
                        )->searchable(),


                    Repeater::make('items')
                        ->columns(3)
                        ->relationship()
                        ->schema([

                            Select::make('product_id')
                                ->relationship(
                                    'product',
                                    'name',
                                    fn (Builder $query, Get $get) =>
                                    $query->whereRelation(
                                        'tenant',
                                        'tenant_id',
                                        '=',
                                        Filament::getTenant()->id
                                    )->whereRelation(
                                        'store',
                                        'store_id',
                                        '=',
                                        $get('../../store_id')
                                    )
                                )->searchable(),

                            TextInput::make('amount')
                                ->reactive()
                                ->afterStateUpdated(function ($state, Set $set, Get $get) {
                                    $price = Product::find($get('product_id'))?->price;

                                    $state = $price ? $state * $price : null;

                                    $set('order_value', $state);
                                })
                                ->debounce(600)
                                ->numeric()->required(),


                            TextInput::make('order_value')->readOnly()
                        ])
                        ->mutateRelationshipDataBeforeCreateUsing(function (array $data, Get $get) {
                            $data['tenant_id'] = Filament::getTenant()->id;
                            $data['store_id'] = $get('store_id');

                            return $data;
                        }),

                ]),

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')->sortable(),
                TextColumn::make('user.name')->searchable(),
                TextColumn::make('items_count')->searchable(),
                TextColumn::make('orderTotal')->money('BRL'),
                TextColumn::make('created_at')->date('d/m/Y H:i:s')
            ])
            ->filters([
                Filter::make('date_filter')->schema(
                    [
                        DatePicker::make('date_start'),
                        DatePicker::make('date_end'),
                    ]
                )->query(function ($query, array $data) {
                    return $query->when(
                        $data['date_start'],
                        fn ($query) => $query->whereDate('created_at', '>=', $data['date_start'])
                    )->when(
                        $data['date_end'],
                        fn ($query) => $query->whereDate('created_at', '<=', $data['date_end'])
                    );
                })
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
            'index' => ListOrders::route('/'),
            'create' => CreateOrder::route('/create'),
            'edit' => EditOrder::route('/{record}/edit'),
        ];
    }

    public static function getNavigationBadge(): ?string
    {
        return self::getModel()::loadWithTenant()->count();
    }
}
