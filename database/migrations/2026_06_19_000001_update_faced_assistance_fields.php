<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faced_assistance', function (Blueprint $table) {
            $table->string('receiving_member')->nullable()->after('family_id');
            $table->string('disaster_name')->nullable()->after('receiving_member');
            $table->string('unit')->nullable()->after('description');
            $table->integer('quantity')->nullable()->after('unit');
            $table->string('provider')->nullable()->after('cost');
        });
    }

    public function down(): void
    {
        Schema::table('faced_assistance', function (Blueprint $table) {
            $table->dropColumn([
                'receiving_member',
                'disaster_name',
                'unit',
                'quantity',
                'provider',
            ]);
        });
    }
};
