<?php

namespace App\Controllers\Billing;

/**
 * Billing Callback
 * ----
 * Seev sends the customer here after checkout. Arriving here proves
 * nothing, so the session is read from Seev before anything is unlocked.
 */
class CallbacksController extends Controller
{
    public function handle()
    {
        // null when Seev could not be reached, or when the payment was not
        // made for your business. Neither one means the payment failed.
        $billingSession = billing()->callback();

        if (!$billingSession) {
            // replace the line below with your own handler :-)
            return response()->json([
                'message' => 'We could not confirm this payment yet',
            ]);
        }

        if ($billingSession->isExpired()) {
            // the payment failed, was declined or was cancelled.
            // replace the line below with your own handler :-)
            return response()->json([
                'message' => 'Payment failed',
            ]);
        }

        if (!$billingSession->isSuccessful()) {
            // Seev has not marked the payment paid yet. The webhook will
            // still arrive. Replace the line below with your own handler :-)
            return response()->json([
                'message' => 'We could not confirm this payment yet',
            ]);
        }

        // activate the subscription tied to the billing session
        $billingSession->activateSubscription();

        // ...

        return response()->redirect('/dashboard');
    }
}
