<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('eccd', function (Blueprint $table) {
            $table->string('birth_order')->nullable();
            $table->string('place_of_birth_type')->nullable();
            $table->string('mother_tongue')->nullable();
            $table->string('mother_tongue_other')->nullable();
            $table->string('other_dialects')->nullable();
            $table->string('height_cm')->nullable();
            $table->string('weight_kg')->nullable();
            $table->string('child_has_items')->nullable();
            
            $table->string('vac_bcg')->nullable();
            $table->string('vac_dpt')->nullable();
            $table->string('vac_polio')->nullable();
            $table->string('vac_hepa')->nullable();
            $table->string('vac_measles')->nullable();
            $table->string('vac_others')->nullable();
            
            $table->string('physical_deformity')->nullable();
            $table->string('problems_with')->nullable();
            $table->boolean('is_left_handed')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eccd', function (Blueprint $table) {
            $table->dropColumn([
                'birth_order', 'place_of_birth_type', 'mother_tongue', 'mother_tongue_other',
                'other_dialects', 'height_cm', 'weight_kg', 'child_has_items',
                'vac_bcg', 'vac_dpt', 'vac_polio', 'vac_hepa', 'vac_measles', 'vac_others',
                'physical_deformity', 'problems_with', 'is_left_handed'
            ]);
        });
    }
};
