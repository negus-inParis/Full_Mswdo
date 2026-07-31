<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->string('supplier')->nullable()->after('budget');
            $table->json('banner_position')->nullable()->after('banner_path');
            $table->json('cover_position')->nullable()->after('cover_path');
            $table->json('theme_colors')->nullable()->after('color');
        });
    }

    public function down(): void
    {
        Schema::table('programs', function (Blueprint $table) {
            $table->dropColumn(['supplier', 'banner_position', 'cover_position', 'theme_colors']);
        });
    }
};
