<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pwd', function (Blueprint $table) {
            $table->string('father_contact')->nullable()->after('father_middle_name');
            $table->string('mother_contact')->nullable()->after('mother_middle_name');
            $table->string('guardian_contact')->nullable()->after('guardian_middle_name');
        });
    }

    public function down(): void
    {
        Schema::table('pwd', function (Blueprint $table) {
            $table->dropColumn(['father_contact', 'mother_contact', 'guardian_contact']);
        });
    }
};
