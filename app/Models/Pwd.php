<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\AutoCapitalizeStrings;

class Pwd extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'pwd';
    protected $primaryKey = 'pwd_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'last_name', 'first_name', 'middle_name', 'suffix',
        'barangay', 'address', 'disability_type', 'cause_of_disability', 'cause_disability_category',
        'cause_disability_details', 'cause_disability_specify', 'occupation', 'education',
        'employment_status', 'employment_category', 'employment_type', 'organization',
        'organization_affiliated', 'org_contact_person', 'org_office_address', 'house_street',
        'father_last_name', 'father_first_name', 'father_middle_name',
        'mother_last_name', 'mother_first_name', 'mother_middle_name',
        'guardian_last_name', 'guardian_first_name', 'guardian_middle_name',
        'accomplished_by_last_name', 'accomplished_by_first_name', 'accomplished_by_middle_name',
        'physician_name', 'processing_officer', 'approving_officer', 'encoder', 'reporting_unit', 'remarks'
    ];

    protected $fillable = [
        'family_id', 'pwd_id_no', 'last_name', 'first_name', 'middle_name', 'suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'contact', 'barangay', 'address',
        'disability_type', 'cause_of_disability', 'cause_disability_category',
        'cause_disability_details', 'cause_disability_specify',
        'occupation', 'education', 'employment_status', 'employment_category', 'employment_type',
        'organization', 'organization_affiliated', 'org_contact_person', 'org_office_address', 'org_tel_no',
        'philhealth_no', 'sss_no', 'gsis_no', 'pagibig_no', 'psn_no',
        'status', 'application_type', 'date_applied',
        'house_street', 'municipality', 'province', 'region',
        'landline_no', 'mobile_no', 'email',
        'father_last_name', 'father_first_name', 'father_middle_name', 'father_contact',
        'mother_last_name', 'mother_first_name', 'mother_middle_name', 'mother_contact',
        'guardian_last_name', 'guardian_first_name', 'guardian_middle_name', 'guardian_contact',
        'accomplished_by_type', 'accomplished_by_last_name', 'accomplished_by_first_name', 'accomplished_by_middle_name',
        'physician_name', 'physician_license_no',
        'processing_officer', 'approving_officer', 'encoder',
        'reporting_unit', 'control_no',
        'remarks', 'is_deleted',
    ];
    protected $casts = ['birthdate' => 'date', 'date_applied' => 'date', 'is_deleted' => 'boolean'];

    public function family() { return $this->belongsTo(Faced::class, 'family_id', 'family_id'); }
    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute()
    {
        $fullName = "{$this->last_name}, {$this->first_name}";
        if ($this->middle_name !== null && trim($this->middle_name) !== '') {
            $fullName .= ", " . trim($this->middle_name);
        }
        return $fullName;
    }

    /**
     * Always compute age from birthdate dynamically.
     */
    public function getAgeAttribute($value)
    {
        if ($this->birthdate) {
            try {
                return (int) Carbon::parse($this->birthdate)->age;
            } catch (\Exception $e) {}
        }
        return is_numeric($value) ? (int) $value : $value;
    }
}
