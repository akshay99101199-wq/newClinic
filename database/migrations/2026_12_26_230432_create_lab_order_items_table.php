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
        Schema::create('lab_order_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lab_order_id')->constrained('lab_orders')->cascadeOnDelete();
            $table->foreignId('test_id')->constrained('lab_tests')->restrictOnDelete();
            $table->decimal('price', 10, 2)->default(0.00);

            $table->string('sample_id')->nullable()->index();
            $table->timestamp('collected_at')->nullable();
            $table->foreignId('collected_by')->nullable()->constrained('users')->nullOnDelete();

            $table->enum('item_status', [
                'pending',
                'collected',
                'rejected',
                'completed',
                'verified'
            ])->default('pending');
            $table->string('rejection_reason')->nullable();

            $table->boolean('is_outsourced')->default(false);
            $table->string('outsourced_lab_name')->nullable();
            $table->foreignId('processed_by')->nullable()->after('collected_by')->constrained('users')->nullOnDelete(); // Lab technician jisne sample run/test kiya
            $table->timestamp('processed_at')->nullable()->after('processed_by');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('lab_order_items');
    }
};
