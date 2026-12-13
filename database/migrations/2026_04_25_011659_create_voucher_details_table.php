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
        Schema::create('voucher_details', function (Blueprint $table) {
            $table->id();
            $table->string('vouchar_no')->nullable();
            $table->string('txnNo')->nullable();
            $table->string('vou_Id')->nullable();
            $table->string('group_code')->nullable();
            $table->string('ledger_code')->nullable();
            $table->string('txn_type')->nullable();
            $table->string('debit_amt')->nullable();
            $table->string('credit_amt')->nullable();
            $table->string('fyear_Id')->nullable();
            $table->string('created_Id')->nullable();
            $table->string('updated_Id')->nullable();
            $table->string('approved_Id')->nullable();
            $table->string('branch_id')->nullable();
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('voucher_details');
    }
};
