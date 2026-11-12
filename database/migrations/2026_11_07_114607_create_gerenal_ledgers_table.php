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
        Schema::create('gerenal_ledgers', function (Blueprint $table) {
            $table->id();
            $table->date('txn_Date');
            $table->string('serialNo');
            $table->string('voucher_no');
            $table->string('vou_id');
            $table->string('member_type')->nullable();
            $table->string('membership_no')->nullable();
            $table->string('account_no')->nullable();
            $table->string('account_name')->nullable();
            $table->string('group_code');
            $table->string('legder_code');
            $table->string('reference_id');
            $table->string('form_name')->nullable();
            $table->enum('transcaion_type',['Dr','Cr']);
            $table->integer('dr_amount')->nullable();
            $table->integer('cr_amount')->nullable();
            $table->enum('txnType', ['manual', 'automatic'])->default('manual');
            $table->string('narration')->nullable();
            $table->string('vouchar')->nullable();
            $table->string('status')->nullable();
            $table->integer('fyear_Id')->nullable();
            $table->integer('created_Id')->nullable();
            $table->integer('updated_Id')->nullable();
            $table->integer('approved_Id')->nullable();
            $table->integer('branch_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gerenal_ledgers');
    }
};
