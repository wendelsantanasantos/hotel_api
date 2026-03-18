<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     */
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->foreignId('room_id')->constrained('rooms')->onDelete('cascade');
            $table->unsignedBigInteger('room_reservation_id');
            $table->string('customer_first_name');
            $table->string('customer_last_name');
            $table->date('arrival_date');
            $table->date('departure_date');
            $table->string('currency_code');
            $table->string('meal_plan');
            $table->integer('guest_count');
            $table->decimal('total_price', 10, 2);
            $table->dateTime('reservation_date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
