<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('aics', function (Blueprint $table) {
            $table->string('intake_reference_no')->nullable()->after('aics_id');
            $table->string('mode_of_admission')->nullable();
            $table->string('referring_party')->nullable();

            $table->string('place_of_birth')->nullable();
            $table->string('religion')->nullable();
            $table->string('nationality')->nullable();
            $table->string('region')->nullable();
            $table->string('province')->nullable();
            $table->string('municipality')->nullable();
            $table->string('educational_attainment')->nullable();
            $table->string('occupation')->nullable();
            $table->decimal('estimated_monthly_income', 10, 2)->nullable();
            $table->string('philhealth_no')->nullable();

            $table->string('beneficiary_last_name')->nullable();
            $table->string('beneficiary_first_name')->nullable();
            $table->string('beneficiary_middle_name')->nullable();
            $table->string('beneficiary_suffix')->nullable();
            $table->string('beneficiary_sex')->nullable();
            $table->date('beneficiary_dob')->nullable();
            $table->string('beneficiary_place_of_birth')->nullable();
            $table->string('relationship_to_beneficiary')->nullable();

            $table->text('problem_presented')->nullable();
            $table->text('social_worker_assessment')->nullable();
            $table->string('client_category')->nullable();
            $table->string('client_sub_category')->nullable();

            $table->string('assistance_type_specify')->nullable();
            $table->string('amount_requested')->nullable();
            $table->string('mode_of_financial_assistance')->nullable();
            $table->string('source_of_assistance')->nullable();
            $table->string('source_of_assistance_specify')->nullable();

            $table->string('interviewed_by')->nullable();
            $table->string('reviewed_approved_by')->nullable();

            $table->date('date_granted')->nullable();
            $table->string('payee_name')->nullable();
            $table->string('payee_address')->nullable();
            $table->text('override_justification')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('aics', function (Blueprint $table) {
            $table->dropColumn([
                'intake_reference_no', 'mode_of_admission', 'referring_party',
                'place_of_birth', 'religion', 'nationality', 'region', 'province', 'municipality',
                'educational_attainment', 'occupation', 'estimated_monthly_income', 'philhealth_no',
                'beneficiary_last_name', 'beneficiary_first_name', 'beneficiary_middle_name', 'beneficiary_suffix',
                'beneficiary_sex', 'beneficiary_dob', 'beneficiary_place_of_birth', 'relationship_to_beneficiary',
                'problem_presented', 'social_worker_assessment', 'client_category', 'client_sub_category',
                'assistance_type_specify', 'amount_requested', 'mode_of_financial_assistance', 'source_of_assistance', 'source_of_assistance_specify',
                'interviewed_by', 'reviewed_approved_by', 'date_granted', 'payee_name', 'payee_address', 'override_justification'
            ]);
        });
    }
};
