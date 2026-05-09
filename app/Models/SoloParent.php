<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoloParent extends Model
{
    protected $table = 'solo_parent';
    protected $primaryKey = 'solo_id';
    
    protected $fillable = [
        'case_number',
        'first_name',
        'middle_name',
        'last_name',
        'suffix',
        'age',
        'sex',
        'birthdate',
        'place_of_birth',
        
        'region',
        'province',
        'municipality',
        'barangay',
        'purok',
        'address',
        
        'educational_attainment',
        'civil_status',
        'occupation',
        'religion',
        'company_agency',
        'monthly_income',
        'contact_numbers',
        'email_address',
        
        'circumstances_of_being_solo_parent',
        'needs_problems_of_solo_parent',
        
        'emergency_name',
        'emergency_relationship',
        'emergency_address',
        'emergency_contact_numbers',
        
        'spd_status',
        'solo_parent_id_no',
        'solo_parent_category',
        'date_issuance',
        'is_deleted'
    ];

    protected $casts = [
        'birthdate' => 'date',
        'date_issuance' => 'date',
        'contact_numbers' => 'array',
        'emergency_contact_numbers' => 'array',
        'is_deleted' => 'boolean'
    ];

    public function familyCompositions()
    {
        return $this->hasMany(SoloParentFamilyComposition::class, 'solo_parent_id', 'solo_id');
    }

    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute() { return trim("{$this->first_name} {$this->middle_name} {$this->last_name} {$this->suffix}"); }
}
