<?php

namespace App\Controllers\Billing;

/**
 * Webhooks Controller
 * ----------
 * This controller processes all webhooks from Seev. Webhooks are stateless,
 * so sessions and authentication aren't available. Leaf checks the
 * signature and parses the payload, giving you the user or subscription
 * straight from the event.
 *
 * Seev tries each delivery once and waits 8 seconds, so answer quickly.
 * The same event can arrive more than once: key your own work on
 * $event->data()['object']['reference'].
 */
class WebhooksController extends Controller
{
    public function handle()
    {
        $event = billing()->webhook();

        /**
         * $event->type() - to get the event type
         * $event->is() - to check if the event is a specific type
         * $event->data()['object'] - the transaction or subscription from Seev
         * $event->tier() - to get the subscription tier (if available)
         * $event->subscription() - to get the current subscription (if available)
         * $event->user() - to get the user the payment or subscription belongs to
         * $event->activateSubscription() - to activate the new subscription
         * $event->markSubscriptionPastDue() - to flag the subscription when a cycle goes unpaid
         * $event->cancelSubscription() - to cancel the subscription
         */

        if ($event->is('payment.succeeded')) {
            // A one-time payment completed.
            // $event->data()['object']['amount_minor'] is what was paid, in pesewas
            // ✅ Give access to your service

            return;
        }

        if ($event->is('payment.failed')) {
            // A one-time payment failed or was cancelled

            return;
        }

        if ($event->is('subscription.activated')) {
            // The first payment landed and the schedule started
            $event->activateSubscription();

            return;
        }

        if ($event->is('subscription.payment_due')) {
            // A new cycle started and Seev sent the customer a payment
            // request. $event->data()['object']['pay_url'] is their link.

            return;
        }

        if ($event->is('subscription.past_due')) {
            // A cycle went unpaid past its grace period.
            // ❌ The user loses access until they pay.
            $event->markSubscriptionPastDue();

            // Seev sends no event when they do pay. When they come back,
            // billing()->refresh($subscriptionId) brings the row up to date.

            return;
        }

        if ($event->is('subscription.cancelled') || $event->is('subscription.completed')) {
            // Stopped by you, by the customer, or after three unpaid
            // cycles. The user keeps access until the period they paid for ends.
            $event->cancelSubscription();

            return;
        }

        // ... handle all other necessary events
    }
}
