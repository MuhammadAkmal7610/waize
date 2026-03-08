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
        Schema::create('missions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->unsignedBigInteger('driver_id')->nullable();

            $table->string('title');
            $table->text('description')->nullable();
            $table->string('amount');
            $table->enum('status', ['En attente','En cours','En livraison','Terminé'])->default('En attente');
            $table->timestamp('accepted_at')->nullable();
            $table->timestamp('started_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->string('time')->nullable();
            $table->string('address')->nullable();
            $table->string('pickup_location')->nullable();
            $table->string('dropoff_location')->nullable();
            $table->string('customer_name');
            $table->string('customer_phone');
            $table->decimal('distance', 8, 2)->nullable();
            $table->decimal('delivery_fee', 10, 2)->nullable();
            $table->timestamps();

            $table->foreign('driver_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};
