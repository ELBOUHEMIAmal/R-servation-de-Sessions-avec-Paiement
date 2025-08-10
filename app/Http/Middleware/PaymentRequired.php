<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class PaymentRequired
{
     
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user->email === 'admin@gmail.com') {
            return $next($request);
        }

        if (!$user->payment_status || $user->payment_status === 'pending') {
            return redirect()->route('payment.select-plan')
                ->with('error', 'Please complete your payment to access the booking calendar.');
        }

        if ($user->payment_type === 'monthly' && $user->payment_status !== 'active') {
            return redirect()->route('payment.select-plan')
                ->with('error', 'Your subscription is not active. Please update your payment method.');
        }

        return $next($request);
    }
}
