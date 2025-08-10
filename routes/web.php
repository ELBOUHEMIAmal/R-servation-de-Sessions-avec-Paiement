<?php

use App\Http\Controllers\DateController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified', 'payment.required'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/payment/select-plan', [PaymentController::class, 'selectPlan'])->name('payment.select-plan');
    Route::post('/payment/process-one-time', [PaymentController::class, 'checkout'])->name('payment.process-one-time');
    Route::post('/payment/process-monthly', [PaymentController::class, 'monthlySubscription'])->name('payment.process-monthly');
    Route::get('/payment/success', [PaymentController::class, 'success'])->name('payment.success');
    Route::get('/payment/subscription-success', [PaymentController::class, 'subscriptionSuccess'])->name('payment.subscription-success');

    Route::middleware('payment.required')->group(function () {
        Route::post('/date/store', [DateController::class, 'store']);
        Route::get('/get-dates', [DateController::class, 'create']);
        Route::put('/date/update/{id}', [DateController::class, 'update']);
        Route::delete('/date/delete/{id}', [DateController::class, 'destroy']);
    });

});

require __DIR__.'/auth.php';
