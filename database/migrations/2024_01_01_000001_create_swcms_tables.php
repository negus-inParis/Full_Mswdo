<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // --- FACED (Family Assessment for Community Empowerment & Development) ---
        Schema::create('faced', function (Blueprint $table) {
            $table->id('family_id');
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('religion')->nullable();
            $table->string('education')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->string('contact_primary')->nullable();
            $table->string('contact_secondary')->nullable();
            $table->string('barangay')->nullable();
            $table->string('purok')->nullable();
            $table->text('address')->nullable();
            $table->string('id_type')->nullable();
            $table->string('id_number')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('fourps_no')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
        });

        // --- FACED Members ---
        Schema::create('faced_members', function (Blueprint $table) {
            $table->id('member_id');
            $table->unsignedBigInteger('family_id');
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->string('relationship')->nullable();
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('education')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('cascade');
        });

        // --- FACED Assistance ---
        Schema::create('faced_assistance', function (Blueprint $table) {
            $table->id('assistance_id');
            $table->unsignedBigInteger('family_id');
            $table->date('date')->nullable();
            $table->string('assistance_type')->nullable();
            $table->string('description')->nullable();
            $table->decimal('cost', 12, 2)->nullable();
            $table->string('source')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('cascade');
        });

        // --- AICS (Assistance to Individuals in Crisis Situations) ---
        Schema::create('aics', function (Blueprint $table) {
            $table->id('aics_id');
            $table->unsignedBigInteger('family_id')->nullable();
            $table->string('client_last_name');
            $table->string('client_first_name');
            $table->string('client_middle_name')->nullable();
            $table->string('client_suffix')->nullable();
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('contact')->nullable();
            $table->string('barangay')->nullable();
            $table->text('address')->nullable();
            $table->date('date')->nullable();
            $table->string('assistance_type')->nullable();
            $table->text('description')->nullable();
            $table->decimal('amount', 12, 2)->nullable();
            $table->string('source_of_fund')->nullable();
            $table->string('status', 30)->default('Pending');
            $table->text('remarks')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('set null');
        });

        // --- AICS Logbook ---
        Schema::create('aics_logbook', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('aics_id')->nullable();
            $table->string('action')->nullable();
            $table->text('details')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamp('logged_at')->useCurrent();
            $table->timestamps();
        });

        // --- Senior Citizens ---
        Schema::create('senior', function (Blueprint $table) {
            $table->id('senior_id');
            $table->unsignedBigInteger('family_id')->nullable();
            $table->string('osca_id')->nullable();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('contact')->nullable();
            $table->string('barangay')->nullable();
            $table->string('purok')->nullable();
            $table->text('address')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('pension_type')->nullable();
            $table->decimal('pension_amount', 12, 2)->nullable();
            $table->string('health_condition')->nullable();
            $table->string('disability')->nullable();
            $table->string('emergency_contact_name')->nullable();
            $table->string('emergency_contact_no')->nullable();
            $table->string('status', 20)->default('Active');
            $table->text('remarks')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('set null');
        });

        // --- Solo Parents ---
        Schema::create('solo_parent', function (Blueprint $table) {
            $table->id('solo_id');
            $table->unsignedBigInteger('family_id')->nullable();
            $table->string('solo_parent_id_no')->nullable();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('contact')->nullable();
            $table->string('barangay')->nullable();
            $table->text('address')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('monthly_income', 12, 2)->nullable();
            $table->integer('number_of_children')->nullable();
            $table->string('classification')->nullable();
            $table->string('category')->nullable();
            $table->string('needs')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('set null');
        });

        // --- ECCD (Early Childhood Care & Development) ---
        Schema::create('eccd', function (Blueprint $table) {
            $table->id('eccd_id');
            $table->unsignedBigInteger('family_id')->nullable();
            $table->string('child_last_name');
            $table->string('child_first_name');
            $table->string('child_middle_name')->nullable();
            $table->string('child_suffix')->nullable();
            $table->date('child_birthdate')->nullable();
            $table->integer('child_age')->nullable();
            $table->string('child_sex', 10)->nullable();
            $table->string('child_barangay')->nullable();
            $table->text('child_address')->nullable();
            $table->string('mother_name')->nullable();
            $table->string('father_name')->nullable();
            $table->string('guardian_name')->nullable();
            $table->string('guardian_contact')->nullable();
            $table->string('center_name')->nullable();
            $table->string('nutritional_status')->nullable();
            $table->string('health_condition')->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('set null');
        });

        // --- PWD (Persons with Disabilities) ---
        Schema::create('pwd', function (Blueprint $table) {
            $table->id('pwd_id');
            $table->unsignedBigInteger('family_id')->nullable();
            $table->string('pwd_id_no')->nullable();
            $table->string('last_name');
            $table->string('first_name');
            $table->string('middle_name')->nullable();
            $table->string('suffix')->nullable();
            $table->date('birthdate')->nullable();
            $table->integer('age')->nullable();
            $table->string('sex', 10)->nullable();
            $table->string('civil_status', 30)->nullable();
            $table->string('contact')->nullable();
            $table->string('barangay')->nullable();
            $table->text('address')->nullable();
            $table->string('disability_type')->nullable();
            $table->string('cause_of_disability')->nullable();
            $table->string('occupation')->nullable();
            $table->string('education')->nullable();
            $table->string('employment_status')->nullable();
            $table->string('organization')->nullable();
            $table->string('philhealth_no')->nullable();
            $table->string('status', 20)->default('Active');
            $table->string('application_type', 20)->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('is_deleted')->default(false);
            $table->timestamps();
            $table->foreign('family_id')->references('family_id')->on('faced')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pwd');
        Schema::dropIfExists('eccd');
        Schema::dropIfExists('solo_parent');
        Schema::dropIfExists('senior');
        Schema::dropIfExists('aics_logbook');
        Schema::dropIfExists('aics');
        Schema::dropIfExists('faced_assistance');
        Schema::dropIfExists('faced_members');
        Schema::dropIfExists('faced');
    }
};
