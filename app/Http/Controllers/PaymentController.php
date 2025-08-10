<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Stripe\Stripe;
use Stripe\Checkout\Session;

class PaymentController extends Controller
{
    /**
     * Show payment selection page after registration
     */
    public function selectPlan(): View
    {
        return view('payment.select-plan');
    }

    /**
     * Handle one-time payment
     */
    public function checkout()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Booking Calendar Access - Lifetime',
                    ],
                    'unit_amount' => 5000,
                ],
                'quantity' => 1,
            ]],
            'mode' => 'payment',
            'success_url' => route('payment.success'),
            'cancel_url' => route('payment.select-plan'),
            'customer_email' => Auth::user()->email,
        ]);

        return redirect($session->url);
    }

    public function success()
    {
        $user = Auth::user();

        $user->update([
            'payment_type' => 'one_time',
            'payment_status' => 'paid',
            'paid_at' => now(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Payment completed successfully!');
    }

    /**
     * subscription
     */
    public function monthlySubscription()
    {
        Stripe::setApiKey(env('STRIPE_SECRET'));

        $session = Session::create([
            'payment_method_types' => ['card'],
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => [
                        'name' => 'Booking Calendar Access - Monthly',
                    ],
                    'unit_amount' => 1000,
                    'recurring' => [
                        'interval' => 'month',
                    ],
                ],
                'quantity' => 1,
            ]],
            'mode' => 'subscription',
            'success_url' => route('payment.subscription-success'),
            'cancel_url' => route('payment.select-plan'),
            'customer_email' => Auth::user()->email,
        ]);

        return redirect($session->url);
    }

    public function subscriptionSuccess()
    {
        $user = Auth::user();

        $user->update([
            'payment_type' => 'monthly',
            'payment_status' => 'active',
            'subscription_started_at' => now(),
            'next_billing_date' => now()->addMonth(),
        ]);

        return redirect()->route('dashboard')->with('success', 'Monthly subscription activated successfully!');
    }
 

}
