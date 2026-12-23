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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('emp_code');
            $table->string('name');
            $table->string('last_name')->nullable();
            $table->string('father_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('branchId')->nullable();
            $table->date('joining_date')->nullable();
            $table->string('age')->nullable();
            $table->string('department')->nullable();
            $table->string('blood_group')->nullable();
            $table->string('about')->nullable();
            $table->string('country')->nullable();
            $table->string('eng_first')->nullable();
            $table->string('relation')->nullable();
            $table->string('relation_first')->nullable();
            $table->string('relation_first_name')->nullable();
            $table->string('emg_scnd_number')->nullable();
            $table->string('emg_scd_relation')->nullable();
            $table->string('emg_scnd_name')->nullable();
            $table->string('branch')->nullable();
            $table->string('mobile')->nullable();
            $table->string('email')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->bigInteger('role_id')->nullable();
            $table->bigInteger('parent_id')->nullable();
            $table->bigInteger('clinic_id')->nullable();
            $table->enum('status',['active','pending','block'])->nullable();
            $table->longText('address')->nullable();
            $table->longText('gender')->nullable();
            $table->longText('city')->nullable();
            $table->longText('state')->nullable();
            $table->longText('pincode')->nullable();
            $table->longText('pancard')->nullable();
            $table->longText('aadharcard')->nullable();
            $table->longText('pancardpic')->nullable();
            $table->longText('aadharcardpic')->nullable();
            $table->longText('aadharcardbackpic')->nullable();
            $table->longText('profile')->nullable();
            $table->longText('signature')->nullable();
            $table->longText('remark')->nullable();
            $table->enum('resetpwd',['default','changed'])->nullable();
            $table->string('account')->nullable();
            $table->string('bank')->nullable();
            $table->string('ifsc')->nullable();
            $table->string('passwordold')->nullable();
            $table->string('otpdate')->nullable();
            $table->bigInteger('otpresend')->nullable();
            $table->string('otpverify')->nullable();
            $table->dateTime('otp_expire')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->softDeletes();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
