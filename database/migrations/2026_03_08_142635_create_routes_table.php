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
        Schema::create('routes', function (Blueprint $table) {
            $table->uuid('id')->primary();

            $table->decimal('distance', 8, 2); 
            $table->string('estimatedTime'); 
            $table->decimal('baseFare', 10, 2); 
            $table->decimal('perKmCharge', 10, 2); 
            $table->decimal('totalFee', 10, 2); 
            $table->string('pickupLocation');
            $table->string('dropoffLocation');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('routes');
    }
};
