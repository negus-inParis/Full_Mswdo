<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('program_beneficiaries', function (Blueprint $table) {
            $table->id();

            // Core relationships
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('family_id');
            $table->unsignedBigInteger('member_id')->nullable(); // NULL = Head of Family is recipient

            // Claim tracking
            $table->string('claim_status', 30)->default('pending');  // pending | received | not_claimed | cancelled | disqualified
            $table->timestamp('claimed_at')->nullable();             // when assistance was received
            $table->unsignedBigInteger('claimed_by')->nullable();    // staff who processed the claim
            $table->decimal('amount_received', 12, 2)->nullable();   // monetary value or equivalent
            $table->text('remarks')->nullable();
            $table->string('proof_path')->nullable();                // upload path for proof of receipt

            $table->timestamps();

            // Foreign Keys
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('cascade');
            $table->foreign('member_id')->references('member_id')->on('faced_members')->onDelete('set null');
            $table->foreign('claimed_by')->references('id')->on('users')->onDelete('set null');

            // Prevent duplicate enrollment (same person in same program)
            // member_id NULL = head of family — MySQL treats NULL as distinct in unique indexes,
            // so we add a functional workaround via application-level validation.
            $table->unique(['program_id', 'family_id', 'member_id'], 'pgm_beneficiary_unique');

            // Indexes for common queries
            $table->index('claim_status');
            $table->index('claimed_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_beneficiaries');
    }
};
