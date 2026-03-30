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
        // Service Table  
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('service_name');
            $table->integer('duration'); // in minutes
            $table->decimal('price', 10, 2); // assuming a maximum of 10 digits with 2 decimal places
            $table->boolean('status')->default(1); // 0 for inactive, 1 for active
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop the 'services' table if it exists
        Schema::dropIfExists('services');
    }
};
