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
        Schema::create('user_templates', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // References admins.id or employees.id
            $table->string('user_type'); // 'admin' or 'employee'
            $table->string('template_key', 20); // PDS, WES, SALN-1A, etc.
            $table->string('file_path'); // Path in storage/app/private/user-templates/
            $table->string('original_name');
            $table->string('mime_type');
            $table->unsignedBigInteger('size'); // File size in bytes
            $table->timestamps();

            // Composite unique key: one template per user per type
            $table->unique(['user_id', 'user_type', 'template_key']);

            // Index for faster lookups
            $table->index(['user_type', 'template_key']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_templates');
    }
};