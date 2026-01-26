<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
             $table->string('payment_status')->default('waiting_payment')->after('status'); // waiting_payment, pending_verification, paid
             $table->string('payment_method')->nullable()->after('total_price');
             $table->string('payment_proof')->nullable()->after('payment_method');
             $table->timestamp('payment_expires_at')->nullable()->after('payment_proof');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
             $table->dropColumn(['payment_method', 'payment_proof', 'payment_expires_at']);
             // We won't revert status to enum to avoid data loss if we have new statuses
        });
    }
};
