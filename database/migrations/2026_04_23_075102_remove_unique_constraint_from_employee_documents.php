<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employee_documents', function (Blueprint $table) {
            $table->dropUnique('uq_employee_doc_type');
        });
    }
    public function down(): void
    {
        Schema::table('employee_documents', function (Blueprint $table) {
            $table->unique(['employee_id', 'document_type'], 'uq_employee_doc_type');
        });
    }
};
