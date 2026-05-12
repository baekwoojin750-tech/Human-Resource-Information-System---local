<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_record_files', function (Blueprint $table) {
            $table->id();

            $table->foreignId('service_record_id')
                  ->constrained('service_records')
                  ->onDelete('cascade');   // auto-delete files when service record is deleted

            $table->string('file_path');           // path inside storage/app/private
            $table->string('original_name');       // original filename uploaded
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();   // bytes
            
            $table->string('file_type', 50)->nullable();  // "document", "certificate", "proof", etc.
            
            $table->timestamps();
            
            // Index for faster queries
            $table->index('service_record_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_record_files');
    }
};