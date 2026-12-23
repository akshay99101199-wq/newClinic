
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ipd_patients', function (Blueprint $table) {
            $table->id();

            // Patient Information
            $table->string('patient_code')->unique();
            $table->string('name');
            $table->string('gender')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->integer('age')->nullable();
            $table->string('blood_group')->nullable();

            // Contact Information
            $table->string('mobile', 15);
            $table->string('alternate_mobile', 15)->nullable();
            $table->string('email')->nullable();

            // Address
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('pincode', 10)->nullable();

            // Emergency Contact
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_mobile', 15)->nullable();
            $table->string('emergency_contact_relation')->nullable();

            // Additional Details
            $table->unsignedBigInteger('branch_id')->nullable();
            $table->text('medical_history')->nullable();
            $table->string('status')->default('active');

            $table->timestamps();
            $table->softDeletes();

            $table->index('mobile');
            $table->index('branch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ipd_patients');
    }
};
