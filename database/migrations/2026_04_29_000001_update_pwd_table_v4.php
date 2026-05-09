<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pwd', function (Blueprint $table) {
            // Application details
            $table->date('date_applied')->nullable()->after('application_type');

            // Detailed address (PSGC cascading)
            $table->string('house_street')->nullable()->after('address');
            $table->string('municipality')->nullable()->after('house_street');
            $table->string('province')->nullable()->after('municipality');
            $table->string('region')->nullable()->after('province');

            // Contact details breakdown
            $table->string('landline_no')->nullable()->after('contact');
            $table->string('mobile_no')->nullable()->after('landline_no');
            $table->string('email')->nullable()->after('mobile_no');

            // Employment details
            $table->string('employment_category')->nullable()->after('employment_status'); // Government/Private
            $table->string('employment_type')->nullable()->after('employment_category');   // Permanent/Seasonal/Casual/Emergency

            // Cause of disability details
            $table->string('cause_disability_category')->nullable()->after('cause_of_disability'); // Congenital/Acquired
            $table->text('cause_disability_details')->nullable()->after('cause_disability_category'); // comma-separated checkbox values
            $table->string('cause_disability_specify')->nullable()->after('cause_disability_details');

            // Organization details
            $table->string('organization_affiliated')->nullable()->after('organization');
            $table->string('org_contact_person')->nullable()->after('organization_affiliated');
            $table->string('org_office_address')->nullable()->after('org_contact_person');
            $table->string('org_tel_no')->nullable()->after('org_office_address');

            // ID Reference Numbers
            $table->string('sss_no')->nullable()->after('philhealth_no');
            $table->string('gsis_no')->nullable()->after('sss_no');
            $table->string('pagibig_no')->nullable()->after('gsis_no');
            $table->string('psn_no')->nullable()->after('pagibig_no');

            // Family Background
            $table->string('father_last_name')->nullable();
            $table->string('father_first_name')->nullable();
            $table->string('father_middle_name')->nullable();
            $table->string('mother_last_name')->nullable();
            $table->string('mother_first_name')->nullable();
            $table->string('mother_middle_name')->nullable();
            $table->string('guardian_last_name')->nullable();
            $table->string('guardian_first_name')->nullable();
            $table->string('guardian_middle_name')->nullable();

            // Accomplished By
            $table->string('accomplished_by_type')->nullable(); // Applicant/Guardian/Representative
            $table->string('accomplished_by_last_name')->nullable();
            $table->string('accomplished_by_first_name')->nullable();
            $table->string('accomplished_by_middle_name')->nullable();

            // Certifying Physician
            $table->string('physician_name')->nullable();
            $table->string('physician_license_no')->nullable();

            // Officers
            $table->string('processing_officer')->nullable();
            $table->string('approving_officer')->nullable();
            $table->string('encoder')->nullable();

            // Reporting Unit & Control
            $table->string('reporting_unit')->nullable();
            $table->string('control_no')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('pwd', function (Blueprint $table) {
            $table->dropColumn([
                'date_applied', 'house_street', 'municipality', 'province', 'region',
                'landline_no', 'mobile_no', 'email',
                'employment_category', 'employment_type',
                'cause_disability_category', 'cause_disability_details', 'cause_disability_specify',
                'organization_affiliated', 'org_contact_person', 'org_office_address', 'org_tel_no',
                'sss_no', 'gsis_no', 'pagibig_no', 'psn_no',
                'father_last_name', 'father_first_name', 'father_middle_name',
                'mother_last_name', 'mother_first_name', 'mother_middle_name',
                'guardian_last_name', 'guardian_first_name', 'guardian_middle_name',
                'accomplished_by_type', 'accomplished_by_last_name', 'accomplished_by_first_name', 'accomplished_by_middle_name',
                'physician_name', 'physician_license_no',
                'processing_officer', 'approving_officer', 'encoder',
                'reporting_unit', 'control_no',
            ]);
        });
    }
};
