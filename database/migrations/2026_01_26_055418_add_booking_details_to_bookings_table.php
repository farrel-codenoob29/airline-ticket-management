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
        Schema::table('bookings', function (Blueprint $table) {
            $table->string('booking_code')->nullable()->after('id')->index(); // Grouping ID e.g. ORD-12345
            $table->string('passenger_title')->nullable()->after('passenger_name'); // Tuan, Nyonya
            $table->string('passenger_email')->nullable()->after('passenger_title'); // Contact email
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['booking_code', 'passenger_title', 'passenger_email']);
        });
    }
};
