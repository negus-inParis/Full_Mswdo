<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Aics;
use Carbon\Carbon;

class NewAicsSeeder extends Seeder
{
    public function run(): void
    {
        // Sample 1: Approved Financial Assistance
        $aics1 = Aics::create([
            'intake_reference_no' => 'AICS-20260418-0001',
            'mode_of_admission' => 'Walk-in',
            'client_last_name' => 'Dela Cruz',
            'client_first_name' => 'Juan',
            'client_middle_name' => 'Santos',
            'birthdate' => '1980-05-15',
            'age' => 45,
            'sex' => 'Male',
            'civil_status' => 'Married',
            'contact' => '09123456789',
            'barangay' => 'Hanopol Weste',
            'address' => 'Purok 1',
            'place_of_birth' => 'Tagbilaran City',
            'religion' => 'Catholic',
            'nationality' => 'Filipino',
            'region' => 'Region VII',
            'province' => 'Bohol',
            'municipality' => 'Balilihan',
            'educational_attainment' => 'High School Graduate',
            'occupation' => 'Farmer',
            'estimated_monthly_income' => 5000.00,
            
            'problem_presented' => 'The client is requesting financial assistance for the medical expenses of his son who was recently hospitalized due to dengue.',
            'social_worker_assessment' => 'Client is a family head with meager income. Highly recommended for financial medical assistance.',
            'client_category' => 'Family Head',
            
            'date' => Carbon::now()->subDays(2)->format('Y-m-d'),
            'assistance_type' => 'Medical',
            'amount_requested' => 3000.00,
            'amount' => 3000.00,
            'mode_of_financial_assistance' => 'Cash',
            'source_of_assistance' => 'Regular Funds',
            'interviewed_by' => 'Maria Clara',
            'reviewed_approved_by' => 'Dr. Jose Rizal',
            
            'status' => 'Approved',
        ]);

        $aics1->familyCompositions()->createMany([
            [
                'first_name' => 'Juana',
                'last_name' => 'Dela Cruz',
                'birth_date' => '1982-10-10',
                'sex' => 'Female',
                'civil_status' => 'Married',
                'relationship' => 'Spouse',
                'educational_attainment' => 'High School',
                'occupation' => 'Housewife',
                'monthly_income' => 0,
            ],
            [
                'first_name' => 'Pedro',
                'last_name' => 'Dela Cruz',
                'birth_date' => '2015-08-20',
                'sex' => 'Male',
                'civil_status' => 'Single',
                'relationship' => 'Son',
                'educational_attainment' => 'Student',
                'occupation' => 'None',
                'monthly_income' => 0,
            ]
        ]);

        // Sample 2: Pending Referral
        $aics2 = Aics::create([
            'intake_reference_no' => 'AICS-20260418-0002',
            'mode_of_admission' => 'Referral',
            'referring_party' => 'Brgy. Captain Lino',
            'client_last_name' => 'Reyes',
            'client_first_name' => 'Anita',
            'birthdate' => '1955-12-01',
            'age' => 70,
            'sex' => 'Female',
            'civil_status' => 'Widowed',
            'contact' => '09987654321',
            'barangay' => 'Del Carmen Sur',
            'address' => 'Sitio Riverside',
            'place_of_birth' => 'Balilihan, Bohol',
            'religion' => 'Catholic',
            'nationality' => 'Filipino',
            'region' => 'Region VII',
            'province' => 'Bohol',
            'municipality' => 'Balilihan',
            'educational_attainment' => 'Elementary',
            'occupation' => 'None',
            'estimated_monthly_income' => 0.00,
            
            'problem_presented' => 'Client is a senior citizen living alone, needing food subsidy.',
            'social_worker_assessment' => 'Client has no permanent source of income and relies on neighbors.',
            'client_category' => 'Senior Citizen',
            
            'date' => Carbon::now()->format('Y-m-d'),
            'assistance_type' => 'Food Subsidy',
            'amount_requested' => 1500.00,
            'amount' => 1500.00,
            'mode_of_financial_assistance' => 'Guarantee Letter',
            'source_of_assistance' => 'Donation',
            'interviewed_by' => 'Maria Clara',
            'reviewed_approved_by' => 'Pending',
            
            'status' => 'Pending',
        ]);
    }
}
