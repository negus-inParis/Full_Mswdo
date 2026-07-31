<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('enrollment_drafts', function (Blueprint $table) {
            $table->id();

            // Core relationships
            $table->unsignedBigInteger('program_id');
            $table->unsignedBigInteger('user_id');

            // Strategy & mode
            $table->string('enrollment_strategy', 50)->default('manual');
            $table->string('eligibility_type', 20); // 'household' | 'individual'

            // Lifecycle status
            $table->string('status', 20)->default('draft'); // draft | reviewing | confirmed | cancelled | expired

            // Flexible JSON state (temporary — not the final source of truth)
            $table->json('filters')->nullable();         // { barangay, search_query, ... }
            $table->json('selection_data')->nullable();   // { strategy_scope, matching_count }
            $table->json('exemption_data')->nullable();   // [{ family_id, member_id, reason }]
            $table->json('summary_data')->nullable();     // { total_matching, total_selected, total_exempted, warnings }

            // Expiration
            $table->timestamp('expires_at')->nullable();

            $table->timestamps();

            // Foreign keys
            $table->foreign('program_id')->references('id')->on('programs')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            // Indexes
            $table->index('status');
            $table->index('expires_at');
            $table->index(['program_id', 'user_id', 'status'], 'draft_lookup');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('enrollment_drafts');
    }
};
