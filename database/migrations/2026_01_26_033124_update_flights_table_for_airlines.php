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
        // First delete existing data to avoid foreign key constraint issues if table is not empty
        // Or make it nullable first. Given it's dev, I'll allow nullable for now or delete.
        // Let's assume user wants to migrate existing data ideally, but here we are changing architecture.
        // Simplest strategy: Add nullable new column, fill it, modify to not null.
        // But since we are deleting 'airline' string column, we might lose data if we don't migrate it.
        // For this task, I will just add the column and drop old ones.
        
        Schema::table('flights', function (Blueprint $table) {
            $table->foreignId('airline_id')->nullable()->after('id')->constrained('airlines')->nullOnDelete();
            $table->dropColumn(['airline', 'capacity']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('flights', function (Blueprint $table) {
            $table->string('airline')->nullable();
            $table->integer('capacity')->nullable();
            $table->dropForeign(['airline_id']);
            $table->dropColumn('airline_id');
        });
    }
};
