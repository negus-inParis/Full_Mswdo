<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Faced;
use App\Models\FacedMember;
use App\Models\Aics;
use App\Models\Senior;
use App\Models\SoloParent;
use App\Models\Eccd;
use App\Models\Pwd;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ── Admin User ──
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@balilihan.gov.ph',
            'password' => Hash::make('admin123'),
            'role' => 'Admin',
            'is_active' => true,
        ]);

        User::create([
            'name' => 'Staff User',
            'email' => 'staff@balilihan.gov.ph',
            'password' => Hash::make('staff123'),
            'role' => 'Staff',
            'is_active' => true,
        ]);

        // ── Sample FACED Families ──
        $families = [
            ['last_name' => 'Dela Cruz', 'first_name' => 'Maria', 'middle_name' => 'Santos', 'birthdate' => '1985-03-15', 'age' => 39, 'sex' => 'Female', 'civil_status' => 'Married', 'barangay' => 'Cogon', 'contact_primary' => '09171234567', 'occupation' => 'Vendor', 'monthly_income' => 8000],
            ['last_name' => 'Reyes', 'first_name' => 'Juan', 'middle_name' => 'Bautista', 'birthdate' => '1978-07-22', 'age' => 46, 'sex' => 'Male', 'civil_status' => 'Married', 'barangay' => 'San Roque', 'contact_primary' => '09181234567', 'occupation' => 'Farmer', 'monthly_income' => 6000],
            ['last_name' => 'Santos', 'first_name' => 'Ana', 'middle_name' => 'Garcia', 'birthdate' => '1990-11-05', 'age' => 34, 'sex' => 'Female', 'civil_status' => 'Single', 'barangay' => 'Del Rosario', 'contact_primary' => '09191234567', 'occupation' => 'Seamstress', 'monthly_income' => 5000],
            ['last_name' => 'Bautista', 'first_name' => 'Pedro', 'middle_name' => 'Ramos', 'birthdate' => '1975-01-10', 'age' => 49, 'sex' => 'Male', 'civil_status' => 'Widowed', 'barangay' => 'Santo Niño', 'contact_primary' => '09201234567', 'occupation' => 'Fisherman', 'monthly_income' => 4500],
            ['last_name' => 'Garcia', 'first_name' => 'Rosa', 'middle_name' => 'Lopez', 'birthdate' => '1982-06-20', 'age' => 42, 'sex' => 'Female', 'civil_status' => 'Separated', 'barangay' => 'Maslog', 'contact_primary' => '09211234567', 'occupation' => 'Laundrywoman', 'monthly_income' => 3500],
        ];

        foreach ($families as $f) {
            $family = Faced::create($f);

            // Add 2 members per family
            FacedMember::create(['family_id' => $family->family_id, 'last_name' => $f['last_name'], 'first_name' => 'Child One', 'relationship' => 'Son', 'birthdate' => '2010-01-01', 'age' => 14, 'sex' => 'Male']);
            FacedMember::create(['family_id' => $family->family_id, 'last_name' => $f['last_name'], 'first_name' => 'Child Two', 'relationship' => 'Daughter', 'birthdate' => '2012-05-15', 'age' => 12, 'sex' => 'Female']);
        }

        // ── Sample AICS ──
        $statuses = ['Pending', 'Approved', 'Released', 'Rejected'];
        $assistTypes = ['Medical', 'Burial', 'Educational', 'Transportation', 'Food'];
        for ($i = 0; $i < 15; $i++) {
            Aics::create([
                'family_id' => rand(1, 5),
                'client_last_name' => $families[$i % 5]['last_name'],
                'client_first_name' => $families[$i % 5]['first_name'],
                'client_middle_name' => $families[$i % 5]['middle_name'],
                'birthdate' => $families[$i % 5]['birthdate'],
                'age' => $families[$i % 5]['age'],
                'sex' => $families[$i % 5]['sex'],
                'barangay' => $families[$i % 5]['barangay'],
                'date' => now()->subDays(rand(1, 90))->format('Y-m-d'),
                'assistance_type' => $assistTypes[array_rand($assistTypes)],
                'amount' => rand(1, 20) * 500,
                'status' => $statuses[array_rand($statuses)],
                'source_of_fund' => 'AICS Fund',
            ]);
        }

        // ── Sample Seniors ──
        $seniorNames = [
            ['last_name' => 'Villanueva', 'first_name' => 'Ricardo', 'barangay' => 'Cogon'],
            ['last_name' => 'Fernandez', 'first_name' => 'Carmen', 'barangay' => 'San Roque'],
            ['last_name' => 'Castillo', 'first_name' => 'Andres', 'barangay' => 'Del Rosario'],
            ['last_name' => 'Torres', 'first_name' => 'Elena', 'barangay' => 'Maslog'],
            ['last_name' => 'Mendoza', 'first_name' => 'Roberto', 'barangay' => 'Santo Niño'],
        ];
        foreach ($seniorNames as $i => $s) {
            Senior::create([
                'family_id' => $i + 1,
                'osca_id' => 'OSCA-' . str_pad($i + 1, 5, '0', STR_PAD_LEFT),
                'last_name' => $s['last_name'],
                'first_name' => $s['first_name'],
                'birthdate' => '19' . rand(40, 55) . '-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
                'age' => rand(65, 85),
                'sex' => $i % 2 == 0 ? 'Male' : 'Female',
                'civil_status' => 'Married',
                'barangay' => $s['barangay'],
                'status' => $i === 4 ? 'DECEASED' : 'ALIVE',
                'pension_type' => 'Social Pension',
                'pension_amount' => 500,
            ]);
        }

        // ── Sample Solo Parents ──
        SoloParent::create(['family_id' => 3, 'last_name' => 'Santos', 'first_name' => 'Ana', 'birthdate' => '1990-11-05', 'age' => 34, 'sex' => 'Female', 'civil_status' => 'Single', 'barangay' => 'Del Rosario', 'number_of_children' => 2, 'classification' => 'Solo Parent', 'category' => 'Unmarried']);
        SoloParent::create(['family_id' => 5, 'last_name' => 'Garcia', 'first_name' => 'Rosa', 'birthdate' => '1982-06-20', 'age' => 42, 'sex' => 'Female', 'civil_status' => 'Separated', 'barangay' => 'Maslog', 'number_of_children' => 3, 'classification' => 'Solo Parent', 'category' => 'Separated']);

        // ── Sample ECCD ──
        Eccd::create(['family_id' => 1, 'child_last_name' => 'Dela Cruz', 'child_first_name' => 'Baby Maria', 'child_birthdate' => '2020-05-01', 'child_age' => 4, 'child_sex' => 'Female', 'child_barangay' => 'Cogon', 'mother_name' => 'Maria Dela Cruz', 'center_name' => 'Cogon Day Care Center', 'nutritional_status' => 'Normal']);
        Eccd::create(['family_id' => 2, 'child_last_name' => 'Reyes', 'child_first_name' => 'Baby Juan', 'child_birthdate' => '2021-03-15', 'child_age' => 3, 'child_sex' => 'Male', 'child_barangay' => 'San Roque', 'mother_name' => 'Mrs. Reyes', 'center_name' => 'San Roque Day Care Center', 'nutritional_status' => 'Underweight']);

        // ── Sample PWD ──
        Pwd::create(['family_id' => 4, 'pwd_id_no' => 'PWD-0001', 'last_name' => 'Bautista', 'first_name' => 'Pedro', 'birthdate' => '1975-01-10', 'age' => 49, 'sex' => 'Male', 'barangay' => 'Santo Niño', 'disability_type' => 'Physical', 'cause_of_disability' => 'Congenital', 'status' => 'Active', 'application_type' => 'New']);
        Pwd::create(['family_id' => 1, 'pwd_id_no' => 'PWD-0002', 'last_name' => 'Dela Cruz', 'first_name' => 'Jose', 'birthdate' => '2008-08-20', 'age' => 16, 'sex' => 'Male', 'barangay' => 'Cogon', 'disability_type' => 'Visual', 'cause_of_disability' => 'Illness', 'status' => 'Active', 'application_type' => 'New']);
    }
}
