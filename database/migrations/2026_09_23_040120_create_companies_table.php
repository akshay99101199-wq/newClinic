<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->string('company_name');
            $table->string('reg_no');
            $table->date('reg_date');
            $table->string('phone_no');
            $table->string('email_id');
            $table->string('address');
            $table->string('pan_no')->nullable();
            $table->string('gst_no')->nullable();
            $table->string('logo')->nullable();
            $table->date('closed_date')->nullable();
            $table->enum('status',['active','inactive','closed']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
