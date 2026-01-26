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
        Schema::table('flights', function (Blueprint $table) {
            $table->decimal('price_economy', 10, 2)->nullable()->after('capacity');
            $table->decimal('price_business', 10, 2)->nullable()->after('price_economy');
            $table->decimal('price_first_class', 10, 2)->nullable()->after('price_business');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->dropColumn(['price_economy', 'price_business', 'price_first_class']);
        });
    }
};
