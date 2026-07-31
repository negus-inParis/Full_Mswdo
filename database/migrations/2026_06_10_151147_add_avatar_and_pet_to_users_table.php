<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Adds user personalization columns:
 *
 *  avatar_type   – 'initial' (default letter avatar), or a preset animal name
 *                  ('cat', 'dog', 'capybara', 'monkey'), or 'upload' for custom photo
 *  avatar_path   – filesystem path to an uploaded avatar image (null for presets)
 *  accent_color  – hex color code for the user's profile theme accent
 *  pet_type      – optional animated pet companion ('cat', 'dog', 'capybara', 'monkey')
 *
 * All columns have sensible defaults so existing user rows are unaffected.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar_type', 20)->default('initial')->after('is_active');
            $table->string('avatar_path')->nullable()->after('avatar_type');
            $table->string('accent_color', 7)->default('#6366f1')->after('avatar_path');
            $table->string('pet_type', 20)->nullable()->after('accent_color');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['avatar_type', 'avatar_path', 'accent_color', 'pet_type']);
        });
    }
};
