<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('solo_parent', function (Blueprint $table) {
            if (!Schema::hasColumn('solo_parent', 'solo_parent_category')) {
                $table->string('solo_parent_category')->nullable();
            }
        });
    }

    public function down(): void
    {
        // SQLite doesn't support dropColumn well, leave as-is
    }
};
