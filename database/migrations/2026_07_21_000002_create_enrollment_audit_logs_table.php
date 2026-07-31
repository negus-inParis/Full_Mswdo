<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment_audit_logs', function (Blueprint $table) {
            $table->id();

            // Context
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('enrollment_session_id')->nullable(); // links to enrollment_drafts.id

            // Target entity
            $table->unsignedBigInteger('beneficiary_id')->nullable();       // FK → program_beneficiaries.id
            $table->unsignedBigInteger('household_id')->nullable();         // FK → faced.family_id

            // Action tracking
            $table->string('action', 50);           // strategy_selected, filters_applied, beneficiary_enrolled, etc.
            $table->string('entity_type', 50)->nullable(); // 'family', 'member', 'draft', 'program'
            $table->unsignedBigInteger('entity_id')->nullable();

            // Change tracking (JSON for flexibility)
            $table->json('old_value')->nullable();
            $table->json('new_value')->nullable();
            $table->text('reason')->nullable();
            $table->json('metadata')->nullable();    // extra context (batch size, strategy, etc.)

            $table->timestamp('performed_at')->useCurrent();

            // Foreign keys
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('enrollment_session_id')->references('id')->on('enrollment_drafts')->onDelete('set null');

            // Indexes
            $table->index('action');
            $table->index('performed_at');
            $table->index(['program_id', 'action']);
            $table->index('enrollment_session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment_audit_logs');
    }
};
