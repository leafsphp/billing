<?php

namespace App\Controllers\Billing;

/**
 * Checkout
 * ------------
 * Paddle Checkout opens inside a page on your own site. Paddle sends the
 * customer here with ?_ptxn= and a transaction id, and Paddle.js on the
 * page opens the checkout for it.
 *
 * Set this page as your default payment link in Paddle.
 */
class CheckoutsController extends Controller
{
    public function show()
    {
        return response()->view('billing.checkout', [
            'paddle' => billing()->clientSettings(),
        ]);
    }
}
