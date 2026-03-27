<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Add additional fields to orders table for checkout flow
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('shipping_address')->after('status')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->text('notes')->nullable();
            $table->enum('payment_method', ['credit_card', 'debit_card', 'paypal', 'bank_transfer'])->after('status')->default('credit_card');
            $table->string('tracking_number')->nullable()->unique();
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'shipping_address',
                'city',
                'postal_code',
                'notes',
                'payment_method',
                'tracking_number',
                'shipped_at',
                'delivered_at',
            ]);
        });
    }
};
