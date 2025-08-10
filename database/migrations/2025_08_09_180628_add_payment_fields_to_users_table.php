<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('payment_type', ['one_time', 'monthly', 'admin'])->nullable();
            $table->enum('payment_status', ['pending', 'paid', 'active', 'cancelled', 'expired'])->default('pending');
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('subscription_started_at')->nullable();
            $table->timestamp('next_billing_date')->nullable();
            $table->string('stripe_customer_id')->nullable();
            $table->string('stripe_subscription_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'payment_type',
                'payment_status',
                'paid_at',
                'subscription_started_at',
                'next_billing_date',
                'stripe_customer_id',
                'stripe_subscription_id'
            ]);
        });
    }
};
