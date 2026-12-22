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
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('uhid')->nullable();
            $table->string('token_id')->nullable();
            $table->string('txnNo')->nullable();
            $table->dateTime('appointment_date');
            $table->foreignId('patient_id')->constrained()->onDelete('cascade');
            $table->foreignId('doctor_id')->constrained()->onDelete('cascade');
            $table->foreignId('branch_id')->nullable()->constrained()->onDelete('cascade');
            $table->text('medical_history')->nullable();
            $table->text('old_diseases')->nullable();
            $table->enum('status', ['pending', 'confirmed', 'completed', 'cancelled','shifted'])->default('pending');
            $table->text('notes')->nullable();
            $table->enum('type', ['walkin', 'online'])->default('walkin');
            $table->integer('visit_count')->default(1);
            $table->decimal('fees', 10, 2)->default(0);
            $table->decimal('gst_percentage', 5, 2)->nullable(0);
            $table->decimal('gst_amount', 10, 2)->nullable(0);
            $table->decimal('total_amount', 10, 2)->nullable(0);
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
