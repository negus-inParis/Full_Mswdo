<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('faced', function (Blueprint $table) {
            // #23 Permanent Address sub-fields
            $table->string('perm_house_block_lot')->nullable()->after('address');
            $table->string('perm_street')->nullable()->after('perm_house_block_lot');
            $table->string('perm_subdivision')->nullable()->after('perm_street');
            $table->string('perm_barangay')->nullable()->after('perm_subdivision');
            $table->string('perm_city_municipality')->nullable()->after('perm_barangay');
            $table->string('perm_province')->nullable()->after('perm_city_municipality');
            $table->string('perm_zipcode', 10)->nullable()->after('perm_province');

            // #24 OTHERS
            $table->boolean('is_4ps_beneficiary')->default(false)->after('perm_zipcode');
            $table->boolean('is_ip')->default(false)->after('is_4ps_beneficiary');
            $table->string('ip_ethnicity')->nullable()->after('is_ip');
        });
    }

    public function down(): void
    {
        Schema::table('faced', function (Blueprint $table) {
            $table->dropColumn([
                'perm_house_block_lot', 'perm_street', 'perm_subdivision',
                'perm_barangay', 'perm_city_municipality', 'perm_province', 'perm_zipcode',
                'is_4ps_beneficiary', 'is_ip', 'ip_ethnicity',
            ]);
        });
    }
};
