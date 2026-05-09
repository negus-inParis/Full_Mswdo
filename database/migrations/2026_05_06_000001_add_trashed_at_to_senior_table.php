<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds `trashed_at` column to the senior table.
 *
 * When a senior citizen's status is set to DECEASED, the system
 * automatically sets trashed_at to the current timestamp. Records
 * with trashed_at older than 30 days are auto-purged by the
 * senior:purge-deceased artisan command.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('senior', function (Blueprint $table) {
            $table->timestamp('trashed_at')->nullable()->after('is_deleted');
        });
    }

    public function down(): void
    {
        Schema::table('senior', function (Blueprint $table) {
            $table->dropColumn('trashed_at');
        });
    }
};
