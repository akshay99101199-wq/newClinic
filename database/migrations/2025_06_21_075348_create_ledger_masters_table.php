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
        Schema::create('ledger_masters', function (Blueprint $table) {
            $table->id();
            $table->string('serialNo');
            $table->string('group_code');
            $table->string('ledger_code')->unique();
            $table->string('ledger_name');
            $table->unsignedBigInteger('reference_id')->nullable();
            $table->unsignedBigInteger('group_id')->nullable();
            $table->string('rd_sch_id')->nullable();
            $table->string('form_name');
            $table->double('opening_amount')->default(0);
            $table->enum('ledger_type',['Dr','Cr']);
            $table->enum('status',[1,0])->default(1);
            $table->enum('can_change',['Yes','No'])->default('No');
            $table->string('created_id')->nullable();
            $table->string('updated_id')->nullable();
            $table->string('approved_id')->nullable();
            $table->string('deleted_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ledger_masters');
    }
};
