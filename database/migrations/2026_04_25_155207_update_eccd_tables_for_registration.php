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
            $table->string('guardian_relationship')->nullable();
            $table->boolean('is_registered')->default(false);
            $table->string('child_first_language')->nullable();
            $table->string('child_second_language')->nullable();
            
            $table->string('guardian_email')->nullable();

            $table->string('mother_occupation')->nullable();
            $table->text('mother_address')->nullable();
            $table->string('mother_contact_home')->nullable();
            $table->string('mother_contact_work')->nullable();

            $table->string('father_occupation')->nullable();
            $table->text('father_address')->nullable();
            $table->string('father_contact_home')->nullable();
            $table->string('father_contact_work')->nullable();

            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_relationship')->nullable();
            $table->string('emergency_contact_home')->nullable();
            $table->string('emergency_contact_work')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('eccd', function (Blueprint $table) {
            $table->dropColumn([
                'guardian_relationship',
                'is_registered',
                'child_first_language',
                'child_second_language',
                'guardian_email',
                'mother_occupation',
                'mother_address',
                'mother_contact_home',
                'mother_contact_work',
                'father_occupation',
                'father_address',
                'father_contact_home',
                'father_contact_work',
                'emergency_contact_name',
                'emergency_contact_relationship',
                'emergency_contact_home',
                'emergency_contact_work',
            ]);
        });
    }
};
