<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class Aics extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'aics';
    protected $primaryKey = 'aics_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'client_last_name', 'client_first_name', 'client_middle_name', 'client_suffix',
        'beneficiary_last_name', 'beneficiary_first_name', 'beneficiary_middle_name', 'beneficiary_suffix',
        'place_of_birth', 'beneficiary_place_of_birth', 'relationship_to_beneficiary',
        'payee_name', 'payee_address', 'religion', 'nationality', 'barangay', 'address',
        'educational_attainment', 'occupation', 'assistance_type', 'source_of_assistance', 'source_of_fund'
    ];
    protected $fillable = [
        'family_id', 'intake_reference_no', 'mode_of_admission', 'referring_party',
        'client_last_name', 'client_first_name', 'client_middle_name', 'client_suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'contact', 'barangay', 'address',
        'place_of_birth', 'religion', 'nationality', 'region', 'province', 'municipality',
        'educational_attainment', 'occupation', 'estimated_monthly_income', 'philhealth_no',
        'beneficiary_last_name', 'beneficiary_first_name', 'beneficiary_middle_name', 'beneficiary_suffix',
        'beneficiary_sex', 'beneficiary_dob', 'beneficiary_place_of_birth', 'relationship_to_beneficiary',
        'problem_presented', 'social_worker_assessment', 'client_category', 'client_sub_category',
        'date', 'assistance_type', 'assistance_type_specify', 'description', 'amount_requested',
        'amount', 'mode_of_financial_assistance', 'source_of_assistance', 'source_of_assistance_specify', 'source_of_fund',
        'interviewed_by', 'reviewed_approved_by', 'date_granted', 'payee_name', 'payee_address', 'override_justification',
        'status', 'remarks', 'is_deleted',
    ];
    protected $casts = [
        'date' => 'date', 
        'birthdate' => 'date', 
        'beneficiary_dob' => 'date', 
        'date_granted' => 'date',
        'age' => 'integer',
        'amount' => 'decimal:2', 
        'estimated_monthly_income' => 'decimal:2',
        'is_deleted' => 'boolean'
    ];

    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }

    public function familyCompositions()
    {
        return $this->hasMany(AicsFamilyComposition::class, 'aics_id', 'aics_id');
    }

    public function getClientFullNameAttribute()
    {
        $fullName = "{$this->client_last_name}, {$this->client_first_name}";
        if ($this->client_middle_name !== null && trim($this->client_middle_name) !== '') {
            $fullName .= ", " . trim($this->client_middle_name);
        }
        return $fullName;
    }

    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }
}
