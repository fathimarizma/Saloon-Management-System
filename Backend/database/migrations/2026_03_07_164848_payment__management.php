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
        //Payment Table
        //Payment Table
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('appointment_id');
            $table->decimal('amount', 10, 2);
            $table->enum('payment_type', ['cash', 'card']);
            $table->date('paid_date');
            $table->boolean('status')->default(1); // 0 for inactive, 1 for active
            $table->timestamps();

            // Foreign key constraint
           // $table->foreign('appointment_id')->references('id')->on('appointments')->onDelete('cascade');
            $table->foreign('appointment_id')->references('id')->on('appointments')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the 'payments' table if it exists
        Schema::dropIfExists('payments');
    }
};
