<?php

namespace App\Controllers\Billing;

/**
 * Billing Callback
 * ----
 * The checkout page sends the customer here once Paddle Checkout is done.
 * The transaction is read from Paddle with your API key before anything
 * is unlocked.
 */
class CallbacksController extends Controller
{
    public function handle()
    {
        $billingSession = billing()->callback();

        if (!$billingSession || !$billingSession->isSuccessful()) {
            // Paddle can take a moment to mark a transaction paid, and the
            // webhook will still arrive. Replace the line below with your
            // own handler :-)
            return response()->json([
                'message' => 'We could not confirm this payment yet',
            ]);
        }

        // tie the Paddle customer to the user for future reference
        billing()->updateCustomer((string) $billingSession->customer);

        // activate the subscription/trial mode tied to the billing session
        $billingSession->activateSubscription();

        // ...

        return response()->redirect('/dashboard');
    }
}
