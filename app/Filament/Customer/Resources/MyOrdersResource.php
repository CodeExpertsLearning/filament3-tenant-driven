<?php

namespace App\Filament\Customer\Resources;

use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Actions\ViewAction;
use Filament\Schemas\Components\Flex;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;
use App\Filament\Customer\Resources\MyOrdersResource\Pages\ListMyOrders;
use App\Filament\Customer\Resources\MyOrdersResource\Pages\ViewMyOrders;
use App\Filament\Customer\Resources\MyOrdersResource\Pages;
use App\Filament\Customer\Resources\MyOrdersResource\RelationManagers;
use App\Models\Order;
use Filament\Forms;
use Filament\Infolists;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class MyOrdersResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $modelLabel = 'Pedido';

    protected static ?string $pluralModelLabel = 'Pedidos';

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Meus Pedidos';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                //
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table->modifyQueryUsing(fn (Builder $query) => $query->whereUserId(auth()->id()))
            ->columns([
                TextColumn::make('id')->label('#')->sortable(),
                TextColumn::make('items_count')->label('Produtos')->searchable(),
                TextColumn::make('orderTotal')->label('Total Pedidos')->money('BRL'),
                TextColumn::make('created_at')->label('Pedido em')->date('d/m/Y H:i:s')

            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                // Tables\Actions\EditAction::make(),
            ])
            ->toolbarActions([
                // Tables\Actions\BulkActionGroup::make([
                //     Tables\Actions\DeleteBulkAction::make(),
                // ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Flex::make([

                Section::make([
                    TextEntry::make('code')->label('Código do Pedido'),
                    TextEntry::make('orderTotal')->label('Total pedido')->money('BRL'),
                    TextEntry::make('items_count')->label('Produtos'),
                ])->columns(3),

                Section::make([
                    TextEntry::make('user.name')
                        ->label('Pedido por'),
                    TextEntry::make('created_at')
                        ->label('Em')->date('d/m/Y H:i:s')
                ])->grow(false)

            ])->columnSpanFull()->from('md'),

            Section::make([
                RepeatableEntry::make('items')->schema([
                    TextEntry::make('product.name')->label('Produto'),
                    TextEntry::make('amount')->label('Total Produtos'),
                    TextEntry::make('order_value')->label('Subtotal')->money('BRL'),
                ])
            ])->columns(1)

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
            'index' => ListMyOrders::route('/'),
            // 'create' => Pages\CreateMyOrders::route('/create'),
            'view' => ViewMyOrders::route('/{record}'),
            // 'edit' => Pages\EditMyOrders::route('/{record}/edit'),
        ];
    }
}
