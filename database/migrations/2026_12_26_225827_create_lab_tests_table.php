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
        Schema::create('lab_tests', function (Blueprint $table) {
           $table->id();
            $table->foreignId('category_id')->constrained('lab_categories')->cascadeOnDelete();
            $table->string('test_name'); // e.g., CBC, Blood Sugar Fasting
            $table->string('short_code')->nullable()->index(); // e.g., CBC, BSF
            $table->decimal('price', 10, 2)->default(0.00);
            $table->string('sample_type')->nullable(); // e.g., Blood, Urine, Serum
            $table->unsignedInteger('tat_hours')->default(24); // Turnaround Time
            $table->boolean('is_package')->default(false);
            $table->boolean('status')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('lab_package_tests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('package_id')->constrained('lab_tests')->cascadeOnDelete();
            $table->foreignId('test_id')->constrained('lab_tests')->cascadeOnDelete();
            $table->unique(['package_id', 'test_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_package_tests');
        Schema::dropIfExists('lab_tests');
    }
};
