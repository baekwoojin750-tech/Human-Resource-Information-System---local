<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('folders', function (Blueprint $table) {
            $table->id();
            $table->string('name', 255);
            $table->unsignedBigInteger('parent_id')->nullable();
            $table->string('owner_type', 50);
            $table->unsignedBigInteger('owner_id');
            $table->timestamps();

            $table->foreign('parent_id')
                  ->references('id')->on('folders')
                  ->onDelete('cascade');

            $table->index(['owner_type', 'owner_id'], 'idx_folders_owner');
            $table->index('parent_id', 'idx_folders_parent');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('folders');
    }
};