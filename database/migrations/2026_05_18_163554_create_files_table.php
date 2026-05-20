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
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->string('path');          // e.g., "uploads/projects/my-project.jpg"
            $table->string('filename');      // e.g., "my-project.jpg"
            $table->string('mime_type');     // e.g., "image/jpeg"
            
            // These two fields establish the relationship
            $table->unsignedBigInteger('parent_id'); // Stores the ID of the Project or Service
            $table->string('category');              // Stores 'project', 'service', etc.
            
            $table->timestamps();

            // Indexing these columns speeds up database lookups significantly
            $table->index(['parent_id', 'category']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};
