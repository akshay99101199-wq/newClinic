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
        Schema::create('lab_refernce_ranges', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parameter_id')->constrained('lab_test_parameters')->cascadeOnDelete();
            $table->enum('gender', ['all', 'male', 'female', 'other'])->default('all');
            $table->unsignedInteger('age')->default(0);
            $table->decimal('min_value', 10, 3)->nullable();
            $table->decimal('max_value', 10, 3)->nullable();
            $table->string('text_range')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_refernce_ranges');
    }
};
