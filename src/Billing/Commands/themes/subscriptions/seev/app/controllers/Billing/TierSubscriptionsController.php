<?php

namespace App\Controllers\Billing;

/**
 * Tier Subscriptions
 * ------------
 * Starts a subscription and sends the user to Seev's checkout for the
 * first payment. Seev fixes the price when a subscription starts, so a
 * user who is already subscribed has to cancel before picking another tier.
 */
class TierSubscriptionsController extends Controller
{
    public function handle(string $tierId)
    {
        if (auth()->user()->hasActiveSubscription()) {
            return response()->redirect('/dashboard');
        }

        $session = billing()->subscribe([
            'id' => $tierId,
        ]);

        return response()->redirect(
            $session->url()
        );
    }
}
