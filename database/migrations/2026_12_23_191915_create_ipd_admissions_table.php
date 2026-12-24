<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ipd_admissions', function (Blueprint $table) {
            $table->id();

            $table->string('admission_no')->unique();

            $table->foreignId('patient_id')
                ->constrained('ipd_patients')
                ->cascadeOnDelete();

            $table->unsignedBigInteger('doctor_id')->nullable();
            $table->unsignedBigInteger('branch_id')->nullable();

            $table->dateTime('admission_date');
            $table->dateTime('discharge_date')->nullable();

            $table->string('status')->default('admitted');
            $table->text('admission_note')->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ipd_admissions');
    }
};
