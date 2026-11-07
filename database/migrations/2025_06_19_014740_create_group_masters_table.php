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
        Schema::create('group_masters', function (Blueprint $table) {
            $table->id();
            $table->string('serialNo')->unique();
            $table->string('group_name')->unique();
            $table->string('group_code')->unique();
            $table->string('group_type');
            $table->enum('group_nature',['Dr','Cr']);
            $table->enum('can_change',['Yes','No']);
            $table->enum('status', ['1', '0'])->default('1');
            $table->unsignedBigInteger('updateBy')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_masters');
    }
};
