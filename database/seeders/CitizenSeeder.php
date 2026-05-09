<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CitizenSeeder extends Seeder
{
    public function run(): void
    {
        // ── PURGE all citizen data (order matters for FK constraints) ──
        DB::statement('PRAGMA foreign_keys = OFF');
        DB::table('aics_logbook')->delete();
        DB::table('faced_assistance')->delete();
        DB::table('faced_members')->delete();
        DB::table('aics')->delete();
        DB::table('senior')->delete();
        DB::table('solo_parent')->delete();
        DB::table('eccd')->delete();
        DB::table('pwd')->delete();
        DB::table('faced')->delete();
        // Reset auto-increments (SQLite)
        DB::table('sqlite_sequence')->where('name', 'faced')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'faced_members')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'faced_assistance')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'aics')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'senior')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'solo_parent')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'eccd')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'pwd')->update(['seq' => 0]);
        DB::table('sqlite_sequence')->where('name', 'aics_logbook')->update(['seq' => 0]);
        DB::statement('PRAGMA foreign_keys = ON');

        $this->command->info('All citizen data purged.');

        // ══════════════════════════════════════════════════════════════
        // FAMILY 1: DELA CRUZ HOUSEHOLD (Brgy. Poblacion, Balilihan)
        // ══════════════════════════════════════════════════════════════
        $fam1 = DB::table('faced')->insertGetId([
            'last_name'         => 'Dela Cruz',
            'first_name'        => 'Roberto',
            'middle_name'       => 'Santos',
            'suffix'            => null,
            'birthdate'         => '1955-03-12',
            'age'               => 71,
            'sex'               => 'Male',
            'civil_status'      => 'Married',
            'religion'          => 'Roman Catholic',
            'education'         => 'College Graduate',
            'occupation'        => 'Retired Teacher',
            'monthly_income'    => 8500.00,
            'contact_primary'   => '09171234567',
            'contact_secondary' => null,
            'barangay'          => 'Poblacion',
            'purok'             => '3',
            'address'           => 'Purok 3, Poblacion, Balilihan, Bohol',
            'id_type'           => 'PhilSys National ID',
            'id_number'         => 'PSN-2024-0000123',
            'philhealth_no'     => 'PH-12345678',
            'fourps_no'         => null,
            'remarks'           => null,
            'is_deleted'        => false,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // Family 1 Members
        $members1 = [
            ['last_name'=>'Dela Cruz','first_name'=>'Maria','middle_name'=>'Reyes','suffix'=>null,'relationship'=>'Spouse','birthdate'=>'1958-07-22','age'=>67,'sex'=>'Female','civil_status'=>'Married','education'=>'College Graduate','occupation'=>'Housewife','monthly_income'=>0],
            ['last_name'=>'Dela Cruz','first_name'=>'Juan','middle_name'=>'Santos','suffix'=>'Jr.','relationship'=>'Son','birthdate'=>'1985-01-15','age'=>41,'sex'=>'Male','civil_status'=>'Single','education'=>'College Graduate','occupation'=>'Electrician','monthly_income'=>12000],
            ['last_name'=>'Dela Cruz','first_name'=>'Ana','middle_name'=>'Santos','suffix'=>null,'relationship'=>'Daughter','birthdate'=>'1990-11-03','age'=>35,'sex'=>'Female','civil_status'=>'Separated','education'=>'College Level','occupation'=>'Vendor','monthly_income'=>6000],
            ['last_name'=>'Dela Cruz','first_name'=>'Miguel','middle_name'=>'Santos','suffix'=>null,'relationship'=>'Grandchild','birthdate'=>'2021-06-18','age'=>4,'sex'=>'Male','civil_status'=>'Single','education'=>'Day Care','occupation'=>null,'monthly_income'=>null],
        ];
        foreach ($members1 as $m) {
            DB::table('faced_members')->insert(array_merge($m, [
                'family_id' => $fam1, 'remarks' => null, 'created_at' => now(), 'updated_at' => now(),
            ]));
        }

        // Roberto = Senior Citizen
        DB::table('senior')->insert([
            'family_id' => $fam1, 'osca_id' => 'OSCA-2024-001',
            'last_name' => 'Dela Cruz', 'first_name' => 'Roberto', 'middle_name' => 'Santos', 'suffix' => null,
            'birthdate' => '1955-03-12', 'age' => 71, 'sex' => 'Male', 'civil_status' => 'Married',
            'contact' => '09171234567', 'barangay' => 'Poblacion', 'purok' => '3',
            'address' => 'Purok 3, Poblacion, Balilihan, Bohol',
            'philhealth_no' => 'PH-12345678', 'pension_type' => 'GSIS', 'pension_amount' => 5000,
            'health_condition' => 'Hypertension', 'disability' => null,
            'emergency_contact_name' => 'Maria Dela Cruz', 'emergency_contact_no' => '09171234567',
            'status' => 'Active', 'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Maria = Senior Citizen
        DB::table('senior')->insert([
            'family_id' => $fam1, 'osca_id' => 'OSCA-2024-002',
            'last_name' => 'Dela Cruz', 'first_name' => 'Maria', 'middle_name' => 'Reyes', 'suffix' => null,
            'birthdate' => '1958-07-22', 'age' => 67, 'sex' => 'Female', 'civil_status' => 'Married',
            'contact' => '09171234567', 'barangay' => 'Poblacion', 'purok' => '3',
            'address' => 'Purok 3, Poblacion, Balilihan, Bohol',
            'philhealth_no' => 'PH-12345679', 'pension_type' => 'SSS', 'pension_amount' => 3000,
            'health_condition' => 'Arthritis', 'disability' => null,
            'emergency_contact_name' => 'Roberto Dela Cruz', 'emergency_contact_no' => '09171234567',
            'status' => 'Active', 'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Ana = Solo Parent
        DB::table('solo_parent')->insert([
            'first_name' => 'Ana', 'middle_name' => 'Santos', 'last_name' => 'Dela Cruz', 'suffix' => null,
            'age' => 35, 'sex' => 'Female', 'birthdate' => '1990-11-03', 'place_of_birth' => 'Tagbilaran City',
            'barangay' => 'Poblacion', 'purok' => '3', 'address' => 'Purok 3, Poblacion, Balilihan, Bohol',
            'educational_attainment' => 'College Level', 'civil_status' => 'Separated',
            'occupation' => 'Vendor', 'religion' => 'Roman Catholic', 'monthly_income' => 6000,
            'contact_numbers' => json_encode(['09181234568']),
            'circumstances_of_being_solo_parent' => 'Separated from spouse',
            'needs_problems_of_solo_parent' => 'Financial assistance for child education',
            'solo_parent_id_no' => 'SP-2024-001',
            'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Miguel = ECCD
        DB::table('eccd')->insert([
            'family_id' => $fam1,
            'child_last_name' => 'Dela Cruz', 'child_first_name' => 'Miguel', 'child_middle_name' => 'Santos',
            'child_birthdate' => '2021-06-18', 'child_age' => 4, 'child_sex' => 'Male',
            'child_barangay' => 'Poblacion', 'child_address' => 'Purok 3, Poblacion, Balilihan',
            'mother_name' => 'Ana Santos Dela Cruz', 'father_name' => null,
            'guardian_name' => 'Ana Santos Dela Cruz', 'guardian_contact' => '09181234568',
            'center_name' => 'Poblacion Day Care Center', 'nutritional_status' => 'Normal',
            'health_condition' => 'Healthy', 'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // AICS for this family (Roberto applied for Medical)
        DB::table('aics')->insert([
            'family_id' => $fam1,
            'client_last_name' => 'Dela Cruz', 'client_first_name' => 'Roberto', 'client_middle_name' => 'Santos',
            'birthdate' => '1955-03-12', 'age' => 71, 'sex' => 'Male', 'civil_status' => 'Married',
            'contact' => '09171234567', 'barangay' => 'Poblacion',
            'address' => 'Purok 3, Poblacion, Balilihan, Bohol',
            'date' => '2026-04-10', 'assistance_type' => 'Medical',
            'description' => 'Maintenance medicine for hypertension',
            'amount' => 3000, 'source_of_fund' => 'LGU',
            'status' => 'Released', 'date_granted' => '2026-04-12',
            'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Family Assistance Record
        DB::table('faced_assistance')->insert([
            'family_id' => $fam1, 'date' => '2026-03-15',
            'assistance_type' => 'Food Pack', 'description' => 'Emergency food pack during typhoon',
            'cost' => 1500, 'source' => 'DSWD', 'remarks' => null,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->command->info('Family 1: Dela Cruz household seeded.');

        // ══════════════════════════════════════════════════════════════
        // FAMILY 2: VILLANUEVA HOUSEHOLD (Brgy. Hanopol Weste)
        // ══════════════════════════════════════════════════════════════
        $fam2 = DB::table('faced')->insertGetId([
            'last_name'         => 'Villanueva',
            'first_name'        => 'Ricardo',
            'middle_name'       => 'Mendoza',
            'suffix'            => null,
            'birthdate'         => '1970-09-05',
            'age'               => 55,
            'sex'               => 'Male',
            'civil_status'      => 'Married',
            'religion'          => 'Born Again Christian',
            'education'         => 'High School Graduate',
            'occupation'        => 'Farmer',
            'monthly_income'    => 5000.00,
            'contact_primary'   => '09261234890',
            'contact_secondary' => null,
            'barangay'          => 'Hanopol Weste',
            'purok'             => '1',
            'address'           => 'Purok 1, Hanopol Weste, Balilihan, Bohol',
            'id_type'           => "Voter's ID",
            'id_number'         => 'VTR-2022-7890',
            'philhealth_no'     => 'PH-87654321',
            'fourps_no'         => '4PS-HW-2023-045',
            'remarks'           => '4Ps beneficiary household',
            'is_deleted'        => false,
            'created_at'        => now(),
            'updated_at'        => now(),
        ]);

        // Family 2 Members
        $members2 = [
            ['last_name'=>'Villanueva','first_name'=>'Lourdes','middle_name'=>'Bautista','suffix'=>null,'relationship'=>'Spouse','birthdate'=>'1973-12-01','age'=>52,'sex'=>'Female','civil_status'=>'Married','education'=>'Elementary Graduate','occupation'=>'Laundrywoman','monthly_income'=>3000],
            ['last_name'=>'Villanueva','first_name'=>'Mark','middle_name'=>'Mendoza','suffix'=>null,'relationship'=>'Son','birthdate'=>'1998-04-20','age'=>28,'sex'=>'Male','civil_status'=>'Single','education'=>'College Graduate','occupation'=>'Construction Worker','monthly_income'=>10000],
            ['last_name'=>'Villanueva','first_name'=>'Grace','middle_name'=>'Mendoza','suffix'=>null,'relationship'=>'Daughter','birthdate'=>'2005-08-14','age'=>20,'sex'=>'Female','civil_status'=>'Single','education'=>'College Level','occupation'=>'Student','monthly_income'=>null],
            ['last_name'=>'Villanueva','first_name'=>'Lito','middle_name'=>'Mendoza','suffix'=>null,'relationship'=>'Son','birthdate'=>'2019-02-28','age'=>7,'sex'=>'Male','civil_status'=>'Single','education'=>'Grade 1','occupation'=>null,'monthly_income'=>null],
        ];
        foreach ($members2 as $m) {
            DB::table('faced_members')->insert(array_merge($m, [
                'family_id' => $fam2, 'remarks' => null, 'created_at' => now(), 'updated_at' => now(),
            ]));
        }

        // Mark = PWD
        DB::table('pwd')->insert([
            'family_id' => $fam2, 'pwd_id_no' => 'PWD-2024-001',
            'last_name' => 'Villanueva', 'first_name' => 'Mark', 'middle_name' => 'Mendoza', 'suffix' => null,
            'birthdate' => '1998-04-20', 'age' => 28, 'sex' => 'Male', 'civil_status' => 'Single',
            'contact' => '09261234891', 'barangay' => 'Hanopol Weste',
            'address' => 'Purok 1, Hanopol Weste, Balilihan, Bohol',
            'disability_type' => 'Physical', 'cause_of_disability' => 'Congenital',
            'occupation' => 'Construction Worker', 'education' => 'College Graduate',
            'employment_status' => 'Employed', 'organization' => null,
            'philhealth_no' => 'PH-99887766', 'status' => 'Active', 'application_type' => 'New',
            'remarks' => 'Left leg disability, uses prosthetic', 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // AICS for Mark (Financial assistance)
        DB::table('aics')->insert([
            'family_id' => $fam2,
            'client_last_name' => 'Villanueva', 'client_first_name' => 'Mark', 'client_middle_name' => 'Mendoza',
            'birthdate' => '1998-04-20', 'age' => 28, 'sex' => 'Male', 'civil_status' => 'Single',
            'contact' => '09261234891', 'barangay' => 'Hanopol Weste',
            'address' => 'Purok 1, Hanopol Weste, Balilihan, Bohol',
            'date' => '2026-05-01', 'assistance_type' => 'Financial',
            'description' => 'Prosthetic maintenance and repair',
            'amount' => 5000, 'source_of_fund' => 'DSWD',
            'status' => 'Approved', 'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // AICS for Ricardo (Educational for Grace)
        DB::table('aics')->insert([
            'family_id' => $fam2,
            'client_last_name' => 'Villanueva', 'client_first_name' => 'Ricardo', 'client_middle_name' => 'Mendoza',
            'birthdate' => '1970-09-05', 'age' => 55, 'sex' => 'Male', 'civil_status' => 'Married',
            'contact' => '09261234890', 'barangay' => 'Hanopol Weste',
            'address' => 'Purok 1, Hanopol Weste, Balilihan, Bohol',
            'date' => '2026-04-20', 'assistance_type' => 'Educational',
            'description' => 'Tuition assistance for daughter Grace — 2nd semester',
            'amount' => 8000, 'source_of_fund' => 'LGU',
            'status' => 'Released', 'date_granted' => '2026-04-25',
            'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // AICS pending for Lourdes (Burial assistance for relative)
        DB::table('aics')->insert([
            'family_id' => $fam2,
            'client_last_name' => 'Villanueva', 'client_first_name' => 'Lourdes', 'client_middle_name' => 'Bautista',
            'birthdate' => '1973-12-01', 'age' => 52, 'sex' => 'Female', 'civil_status' => 'Married',
            'contact' => '09261234890', 'barangay' => 'Hanopol Weste',
            'address' => 'Purok 1, Hanopol Weste, Balilihan, Bohol',
            'date' => '2026-05-05', 'assistance_type' => 'Burial',
            'description' => 'Burial assistance for deceased relative',
            'amount' => 10000, 'source_of_fund' => 'DSWD',
            'status' => 'Pending', 'remarks' => null, 'is_deleted' => false,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        // Family 2 Assistance Record
        DB::table('faced_assistance')->insert([
            'family_id' => $fam2, 'date' => '2026-01-10',
            'assistance_type' => 'Livelihood', 'description' => 'Seed capital for vegetable farming',
            'cost' => 5000, 'source' => 'DA-LGU', 'remarks' => null,
            'created_at' => now(), 'updated_at' => now(),
        ]);
        DB::table('faced_assistance')->insert([
            'family_id' => $fam2, 'date' => '2026-03-20',
            'assistance_type' => 'Relief Goods', 'description' => 'Disaster relief package — flooding',
            'cost' => 2000, 'source' => 'LGU Balilihan', 'remarks' => null,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->command->info('Family 2: Villanueva household seeded.');
        $this->command->info('Done! 2 families with full composition and program cross-references.');
    }
}
