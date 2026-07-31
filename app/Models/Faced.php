<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class Faced extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'faced';
    protected $primaryKey = 'family_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'last_name', 'first_name', 'middle_name', 'suffix', 'name_extension',
        'birthplace', 'religion', 'education', 'occupation', 'mothers_maiden_name',
        'perm_house_block_lot', 'perm_street', 'perm_subdivision', 'purok', 'address',
        'evacuation_center', 'ip_ethnicity'
    ];

    protected $fillable = [
        // Location (PSGC) — Fields 1-6
        'region', 'region_code', 'province', 'province_code',
        'district', 'city_municipality', 'city_municipality_code',
        'barangay', 'barangay_code', 'evacuation_center',
        // Head of Family — Fields 7-22
        'last_name', 'first_name', 'middle_name', 'suffix', 'name_extension',
        'birthdate', 'age', 'birthplace', 'sex', 'civil_status',
        'mothers_maiden_name', 'religion',
        'education', 'occupation', 'monthly_income',
        'id_type', 'id_number', 'id_card_type', 'id_card_number',
        'contact_primary', 'contact_secondary',
        // #23 Permanent Address
        'perm_house_block_lot', 'perm_street', 'perm_subdivision',
        'perm_barangay', 'perm_city_municipality', 'perm_province', 'perm_zipcode',
        'purok', 'address',
        // #24 Others
        'is_4ps_beneficiary', 'is_ip', 'ip_ethnicity',
        // #26 Vulnerable Family Members
        'vuln_older_persons', 'vuln_pregnant_women',
        'vuln_lactating_women', 'vuln_pwds_medical',
        // #27 House Ownership, #28 Shelter Damage
        'house_ownership', 'shelter_damage',
        // Meta
        'philhealth_no', 'fourps_no',
        'remarks', 'is_deleted',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'age' => 'integer',
        'monthly_income' => 'decimal:2',
        'is_deleted' => 'boolean',
        'is_4ps_beneficiary' => 'boolean',
        'is_ip' => 'boolean',
    ];

    public function members()
    {
        return $this->hasMany(FacedMember::class, 'family_id', 'family_id');
    }

    public function assistance()
    {
        return $this->hasMany(FacedAssistance::class, 'family_id', 'family_id');
    }

    public function aics()
    {
        return $this->hasMany(Aics::class, 'family_id', 'family_id');
    }

    public function seniors()
    {
        return $this->hasMany(Senior::class, 'family_id', 'family_id');
    }

    public function soloParents()
    {
        return $this->hasMany(SoloParent::class, 'family_id', 'family_id');
    }

    public function eccd()
    {
        return $this->hasMany(Eccd::class, 'family_id', 'family_id');
    }

    public function pwd()
    {
        return $this->hasMany(Pwd::class, 'family_id', 'family_id');
    }

    /**
     * Program beneficiary enrollments for this family.
     * Used by the Family Assistance Record to show program participation.
     */
    public function programBeneficiaries()
    {
        return $this->hasMany(ProgramBeneficiary::class, 'family_id', 'family_id');
    }

    public function getFullNameAttribute()
    {
        $fullName = "{$this->last_name}, {$this->first_name}";
        if ($this->middle_name !== null && trim($this->middle_name) !== '') {
            $fullName .= ", " . trim($this->middle_name);
        }
        return $fullName;
    }

    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }
}
