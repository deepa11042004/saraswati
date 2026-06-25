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
        Schema::create('media', function (Blueprint $table) {
            $table->id();
            $table->morphs('mediable'); // Creates mediable_id and mediable_type
            $table->string('file_name');
            $table->string('file_path');
            $table->string('file_type', 50)->nullable(); // e.g., 'Image', 'PDF'
            $table->unsignedBigInteger('file_size')->nullable(); // in bytes
            $table->string('collection_name')->default('default'); // To specify if it's a 'certificate', 'profile_pic', 'report' etc.
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('media');
    }
};
