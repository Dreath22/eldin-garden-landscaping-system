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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g., 'Lawn Maintenance'
            $table->string('slug')->unique(); // e.g., 'lawn-maintenance' for clean URLs
            $table->text('description')->nullable(); // Brief explanation of the service
            $table->text('features')->nullable(); // Brief features the service offers
            $table->decimal('base_price', 8, 2)->nullable(); // Optional: starting price point
            // $table->string('image')->nullable(); // FontAwesome icon class name (e.g., 'fa-seedling')
            $table->boolean('is_active')->default(true); // Easily turn visibility on/off
            $table->timestamps();
        });
    }

    

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
