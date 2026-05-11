<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 200);
            $table->enum('gender', ['Male', 'Female', 'Other', 'Prefer not to say'])->nullable();
            $table->string('phone_number', 20)->nullable();
            $table->string('allergy', 255)->nullable();
            $table->string('tshirt_size', 10)->nullable();
            $table->string('department', 100)->default('Administration');
            $table->unsignedBigInteger('department_id')->nullable();
            $table->string('position', 100)->nullable();
            $table->date('contract_date')->nullable();
            $table->string('salary_grade', 20)->nullable();
            $table->string('employment_status', 50)->nullable();
            $table->longText('profile_image')->nullable()->comment('Base64 encoded image or URL');
            $table->string('username', 50)->unique();
            $table->string('password')->comment('Hashed password');
            $table->string('email', 100)->nullable();
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->rememberToken();
            $table->timestamps();

            $table->index('status', 'idx_status');
            $table->index('department_id', 'idx_department_id');
            $table->index('gender', 'idx_gender');

            $table->foreign('department_id', 'fk_admins_department')
                  ->references('id')->on('departments')
                  ->onDelete('set null')
                  ->onUpdate('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};