<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('service_records', function (Blueprint $table) {
            $table->id();

            // Polymorphic relationship — supports both Employee and Admin owners.
            // recordable_type stores the fully-qualified model class (e.g. App\Models\Admin),
            // recordable_id stores the owner's primary key.
            $table->morphs('recordable');

            $table->string('title');                 // e.g., "Training Program", "Certification"
            $table->text('description')->nullable(); // optional notes about this service record
            $table->date('date_issued')->nullable(); // when the service was issued/completed

            $table->string('status', 50)->default('active'); // active, archived, pending, etc.

            $table->timestamps();

            // Composite index used by every serviceRecords() query
            $table->index(['recordable_type', 'recordable_id', 'status'], 'sr_recordable_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_records');
    }
};