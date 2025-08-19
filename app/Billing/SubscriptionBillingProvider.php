<?php

namespace App\Billing;

use Filament\Billing\Providers\Contracts\BillingProvider;
use App\Http\Middleware\CheckUserSubscription;
use \Closure;
use Illuminate\Http\RedirectResponse;

class SubscriptionBillingProvider implements BillingProvider
{
    public function getRouteAction(): string|Closure|array
    {
        return function (): RedirectResponse {
            return redirect()->route('subscription.checkout');
        };
    }

    public function getSubscribedMiddleware(): string
    {
        return CheckUserSubscription::class;
    }
}
