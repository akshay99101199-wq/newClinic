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
        Schema::create('vouchers', function (Blueprint $table) {
            $table->id();
            $table->string('vouchar_no')->nullable();
            $table->string('txnNo')->nullable();
            $table->string('txn_date')->nullable();
            $table->string('debit_amt')->nullable();
            $table->string('credit_amt')->nullable();
            $table->string('narration')->nullable();
            $table->string('branchId')->nullable();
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
        Schema::dropIfExists('vouchers');
    }
};
