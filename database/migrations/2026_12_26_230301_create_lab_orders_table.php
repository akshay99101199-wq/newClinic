<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('lab_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_no')->unique();
            $table->foreignId('patient_id')->constrained('patients')->cascadeOnDelete();
            $table->foreignId('opd_id')->nullable()->constrained('opds')->nullOnDelete();
            $table->foreignId('referred_by_doctor_id')->nullable()->constrained('doctors')->nullOnDelete();

            $table->timestamp('received_at')->nullable();
            $table->timestamp('reported_at')->nullable();

            $table->decimal('total_amount', 10, 2)->default(0.00);
            $table->decimal('discount', 10, 2)->default(0.00);
            $table->decimal('net_amount', 10, 2)->default(0.00);
            $table->decimal('paid_amount', 10, 2)->default(0.00);

            $table->enum('payment_status', ['pending', 'partial', 'paid', 'refunded'])->default('pending');
            $table->enum('order_status', [
                'ordered', 'sample_collected', 'in_process',
                'result_entered', 'verified', 'reported', 'cancelled'
            ])->default('ordered');

            $table->text('notes')->nullable();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->after('order_no')->constrained('branches')->nullOnDelete(); // Clinic/Hospital branch jahan doctor ne likha
            $table->foreignId('lab_branch_id')->nullable()->after('branch_id')->constrained('branches')->nullOnDelete();
            $table->foreignId('fyId')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lab_orders');
    }
};
