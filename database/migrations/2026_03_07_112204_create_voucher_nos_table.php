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
        Schema::create('voucher_nos', function (Blueprint $table) {
            $table->id();
            $table->string('txnNo')->nullable()->nullable();
            $table->string('vNo')->unique()->nullable();
            $table->date('txn_date')->nullable();
            $table->string('txnType')->comment('Cash|Bank|Transfer')->nullable();
            $table->string('module')->comment('RD|FD|Saving|Sahre|DDS|Loan')->nullable();
            $table->string('type')->comment('Deposit|Withdraw|Transfer')->nullable();
            $table->string('narration')->nullable();
            $table->string('fyear_id')->nullable();
            $table->string('branch_id')->nullable();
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
        Schema::dropIfExists('voucher_nos');
    }
};
