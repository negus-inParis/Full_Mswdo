<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Alter solo_parent table
        Schema::table('solo_parent', function (Blueprint $table) {
            // Drop old columns that are no longer strictly needed in this format or re-use them.
            // But sqlite has poor support for dropColumn. Let's just add the missing ones.
            $table->string('case_number')->nullable();
            $table->string('place_of_birth')->nullable();
            
            $table->string('region')->nullable();
            $table->string('province')->nullable();
            $table->string('municipality')->nullable();
            $table->string('purok')->nullable();
            // barangay, address already exist
            
            $table->string('educational_attainment')->nullable();
            $table->string('religion')->nullable();
            $table->string('company_agency')->nullable();
            $table->json('contact_numbers')->nullable();
            $table->string('email_address')->nullable();
            
            $table->text('circumstances_of_being_solo_parent')->nullable();
            $table->text('needs_problems_of_solo_parent')->nullable();
            
            $table->string('emergency_name')->nullable();
            $table->string('emergency_relationship')->nullable();
            $table->string('emergency_address')->nullable();
            $table->json('emergency_contact_numbers')->nullable();
            
            $table->string('spd_status')->default('NEW');
            $table->date('date_issuance')->nullable();
            // solo_parent_id_no, category already exist
        });

        // Create solo_parent_family_compositions
        Schema::create('solo_parent_family_compositions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('solo_parent_id');
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('relationship')->nullable();
            $table->string('age')->nullable();
            $table->date('birth_date')->nullable();
            $table->string('civil_status')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('occupation')->nullable();
            $table->string('monthly_income')->nullable();
            $table->timestamps();

            $table->foreign('solo_parent_id')->references('solo_id')->on('solo_parent')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('solo_parent_family_compositions');
        // Schema::table('solo_parent', function (Blueprint $table) { ... drop columns ... });
    }
};
