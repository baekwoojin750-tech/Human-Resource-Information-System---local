<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->string('action', 100);
            $table->string('description')->nullable();
            $table->string('subject_type', 50)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('subject_name')->nullable();
            $table->string('causer_type', 50);
            $table->unsignedBigInteger('causer_id');
            $table->string('causer_name')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();

            $table->index(['causer_type', 'causer_id'], 'idx_logs_causer');
            $table->index('action', 'idx_logs_action');
            $table->index('created_at', 'idx_logs_created');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
    }
};