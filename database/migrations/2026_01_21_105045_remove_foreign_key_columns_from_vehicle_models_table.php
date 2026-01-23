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
        Schema::table('vehicle_models', function (Blueprint $table) {
            // Drop foreign key constraints first
            $table->dropForeign(['transmission_id']);
            $table->dropForeign(['fuel_type_id']);
            $table->dropForeign(['dealer_location_id']);
            $table->dropForeign(['company_id']);
            
            // Drop the columns
            $table->dropColumn(['transmission_id', 'fuel_type_id', 'dealer_location_id', 'company_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('vehicle_models', function (Blueprint $table) {
            // Add back the columns
            $table->foreignId('transmission_id')->nullable()->constrained();
            $table->foreignId('fuel_type_id')->nullable()->constrained();
            $table->foreignId('dealer_location_id')->nullable()->constrained();
            $table->foreignId('company_id')->nullable()->constrained();
        });
    }
};
