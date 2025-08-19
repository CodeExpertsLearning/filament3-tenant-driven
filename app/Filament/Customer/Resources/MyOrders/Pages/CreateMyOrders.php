<?php

namespace App\Filament\Customer\Resources\MyOrders\Pages;

use App\Filament\Customer\Resources\MyOrders\MyOrdersResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateMyOrders extends CreateRecord
{
    protected static string $resource = MyOrdersResource::class;
}
