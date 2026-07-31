<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_activity_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('user_id')->nullable();

            // Action tracking
            $table->string('action');          // e.g. created, updated, status_changed, beneficiary_added, claim_processed
            $table->text('details')->nullable(); // JSON or free-form description of what changed
            $table->timestamp('performed_at')->useCurrent();

            // Foreign Keys
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');

            // Indexes
            $table->index('action');
            $table->index('performed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_activity_logs');
    }
};
