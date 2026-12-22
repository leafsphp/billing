<?php

namespace App\Controllers\Billing;

/**
 * Webhooks Controller
 * ----------
 * This controller processes all webhooks from Paddle. Webhooks are
 * stateless, so sessions and authentication aren't available. Leaf checks
 * the signature and parses the payload, giving you the user or
 * subscription straight from the event.
 *
 * Paddle waits 5 seconds for a 2xx and retries anything else, so answer
 * quickly. A retry carries the same $event->id().
 */
class WebhooksController extends Controller
{
    public function handle()
    {
        $event = billing()->webhook();

        /**
         * $event->id() - Paddle's event id, the same on every retry (store it to skip repeats)
         * $event->type() - to get the event type
         * $event->is() - to check if the event is a specific type
         * $event->data()['object'] - the transaction or subscription from Paddle
         * $event->tier() - to get the subscription tier (if available)
         * $event->subscription() - to get the current subscription (if available)
         * $event->user() - to get the user the payment or subscription belongs to
         * $event->activateSubscription() - to activate the subscription, on the tier it is now on
         * $event->renewSubscription() - to extend the subscription after a successful renewal payment
         * $event->markSubscriptionPastDue() - to flag the subscription when a renewal payment fails
         * $event->cancelSubscription() - to cancel the subscription
         */

        if ($event->is('transaction.completed')) {
            if (($event->data()['object']['origin'] ?? null) === 'subscription_recurring') {
                // Subscription renewed: push end_date a period forward and
                // clear any past_due state from failed earlier attempts
                $event->renewSubscription();
            }

            // Other completed payments
            // ✅ Give access to your service

            return;
        }

        if ($event->is('subscription.activated')) {
            // The first payment landed, or a trial turned into a paid plan
            $event->activateSubscription();

            return;
        }

        if ($event->is('subscription.updated')) {
            if (($event->data()['object']['status'] ?? null) === 'active') {
                // Picks up a change of tier made here or in Paddle's portal.
                // A subscription that is only scheduled to cancel is still active.
                $event->activateSubscription();
            }

            return;
        }

        if ($event->is('subscription.past_due')) {
            // Renewal payment failed: user enters dunning while Paddle retries
            $event->markSubscriptionPastDue();

            // 📧 Maybe email the user to update their card?
            // billing()->portal() gives them a link to do exactly that

            return;
        }

        if ($event->is('subscription.canceled')) {
            // The cancellation took effect
            $event->cancelSubscription();

            return;
        }

        if ($event->is('subscription.paused')) {
            // Subscription was paused
            // ❌ Remove access to your service
            return;
        }

        if ($event->is('subscription.resumed')) {
            // Subscription was resumed
            // ✅ Give access to your service
            return;
        }

        // ... handle all other necessary events
    }
}
