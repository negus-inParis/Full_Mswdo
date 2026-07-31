<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faced', function (Blueprint $table) {
            // #26 Vulnerable Family Members (nullable integers, null = not checked)
            $table->unsignedInteger('vuln_older_persons')->nullable()->after('ip_ethnicity');
            $table->unsignedInteger('vuln_pregnant_women')->nullable()->after('vuln_older_persons');
            $table->unsignedInteger('vuln_lactating_women')->nullable()->after('vuln_pregnant_women');
            $table->unsignedInteger('vuln_pwds_medical')->nullable()->after('vuln_lactating_women');
            // #27 House Ownership (nullable enum-like string)
            $table->string('house_ownership', 30)->nullable()->after('vuln_pwds_medical');
            // #28 Shelter Damage Classification (nullable)
            $table->string('shelter_damage', 30)->nullable()->after('house_ownership');
        });
    }

    public function down(): void
    {
        Schema::table('faced', function (Blueprint $table) {
            $table->dropColumn([
                'vuln_older_persons', 'vuln_pregnant_women',
                'vuln_lactating_women', 'vuln_pwds_medical',
                'house_ownership', 'shelter_damage',
            ]);
        });
    }
};
