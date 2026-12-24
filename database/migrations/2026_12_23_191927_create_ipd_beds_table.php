<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ipd_beds', function (Blueprint $table) {
            $table->id();
            $table->string('bed_number')->unique();
            $table->string('ward_name');
            $table->string('bed_type')->nullable();
            $table->decimal('daily_charge', 10, 2)->default(0);
            $table->enum('status', [
                'available',
                'occupied',
                'reserved',
                'maintenance'
            ])->default('available');

            $table->unsignedBigInteger('branch_id')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ipd_beds');
    }
};
