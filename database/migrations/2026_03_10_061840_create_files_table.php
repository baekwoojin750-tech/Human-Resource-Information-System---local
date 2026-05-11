<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('files', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('folder_id')->nullable();
            $table->string('name', 255);
            $table->string('original_name', 255);
            $table->string('path', 500);
            $table->unsignedBigInteger('size')->default(0);
            $table->string('mime_type', 127)->nullable();
            $table->string('owner_type', 50);
            $table->unsignedBigInteger('owner_id');
            $table->boolean('is_archived')->default(false);
            $table->timestamp('archived_at')->nullable();
            $table->timestamps();

            $table->foreign('folder_id')
                  ->references('id')->on('folders')
                  ->onDelete('set null');

            $table->index(['owner_type', 'owner_id'], 'idx_files_owner');
            $table->index('folder_id', 'idx_files_folder');
            $table->index('is_archived', 'idx_files_archived');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('files');
    }
};