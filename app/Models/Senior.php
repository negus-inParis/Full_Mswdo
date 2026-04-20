<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Senior extends Model
{
    protected $table = 'senior';
    protected $primaryKey = 'senior_id';
    protected $fillable = [
        'family_id', 'osca_id', 'last_name', 'first_name', 'middle_name', 'suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'contact', 'barangay', 'purok', 'address',
        'philhealth_no', 'pension_type', 'pension_amount', 'health_condition', 'disability',
        'emergency_contact_name', 'emergency_contact_no', 'status', 'remarks', 'is_deleted',
        // OSCA Form fields
        'date_of_registration', 'height', 'citizenship', 'place_of_birth', 'weight',
        'educational_attainment', 'skills', 'occupation', 'annual_income', 'tin',
        'spouse_name', 'spouse_occupation', 'spouse_address', 'last_renewal_date'
    ];
    protected $casts = [
        'birthdate' => 'date', 
        'pension_amount' => 'decimal:2', 
        'is_deleted' => 'boolean',
        'date_of_registration' => 'date',
        'last_renewal_date' => 'date'
    ];

    public function family() { return $this->belongsTo(Faced::class, 'family_id', 'family_id'); }
    
    public function familyCompositions() { return $this->hasMany(SeniorFamilyComposition::class, 'senior_id', 'senior_id'); }
    public function organizations() { return $this->hasMany(SeniorOrganization::class, 'senior_id', 'senior_id'); }

    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute() { return trim("{$this->last_name}, {$this->first_name} {$this->middle_name}"); }
}
