<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_documents', function (Blueprint $table) {
            $table->id();

            $table->foreignId('employee_id')
                  ->constrained('employees')
                  ->onDelete('cascade');   // auto-delete docs when employee is deleted

            // PDS, WES, SALN-1A … FTS  (20 chars covers all valid keys)
            $table->string('document_type', 20);

            $table->string('file_path');           // path inside storage/app/private
            $table->string('original_name');       // original filename uploaded
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('size')->nullable();   // bytes

            $table->timestamps();

            // One row per employee per document type — uploading again replaces it
            $table->unique(['employee_id', 'document_type'], 'uq_employee_doc_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_documents');
    }
};