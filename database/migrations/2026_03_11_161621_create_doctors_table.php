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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('title')->nullable(); // D.M., MD, etc.
            $table->string('specialization');
            $table->foreignId('department_id')->constrained()->onDelete('cascade');
            $table->text('bio')->nullable();
            $table->string('email');
            $table->string('phone');
            $table->string('photo')->nullable();
            $table->json('work_days')->nullable(); // ["Monday", "Tuesday", etc.]
            $table->json('languages')->nullable(); // ["English", "Spanish", etc.]
            $table->json('degrees')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
