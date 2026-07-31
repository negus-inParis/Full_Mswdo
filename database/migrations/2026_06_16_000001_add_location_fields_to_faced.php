<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faced', function (Blueprint $table) {
            // Location fields (PSGC-based)
            $table->string('region')->nullable()->after('is_deleted');
            $table->string('region_code', 20)->nullable()->after('region');
            $table->string('province')->nullable()->after('region_code');
            $table->string('province_code', 20)->nullable()->after('province');
            $table->string('district')->nullable()->after('province_code');
            $table->string('city_municipality')->nullable()->after('district');
            $table->string('city_municipality_code', 20)->nullable()->after('city_municipality');
            $table->string('barangay_code', 20)->nullable()->after('barangay');
            $table->string('evacuation_center')->nullable()->after('barangay_code');

            // Additional head-of-family fields
            $table->string('name_extension', 20)->nullable()->after('suffix');
            $table->string('birthplace')->nullable()->after('birthdate');
            $table->string('mothers_maiden_name')->nullable()->after('civil_status');
            $table->string('id_card_type')->nullable()->after('id_type');
            $table->string('id_card_number')->nullable()->after('id_card_type');
        });
    }

    public function down(): void
    {
        Schema::table('faced', function (Blueprint $table) {
            $table->dropColumn([
                'region', 'region_code', 'province', 'province_code',
                'district', 'city_municipality', 'city_municipality_code',
                'barangay_code', 'evacuation_center',
                'name_extension', 'birthplace', 'mothers_maiden_name',
                'id_card_type', 'id_card_number',
            ]);
        });
    }
};
