<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;
use App\Traits\AutoCapitalizeStrings;

class Eccd extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'eccd';
    protected $primaryKey = 'eccd_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'child_last_name', 'child_first_name', 'child_middle_name', 'child_suffix',
        'child_barangay', 'child_address', 'mother_name', 'father_name', 'guardian_name',
        'center_name', 'nutritional_status', 'health_condition', 'remarks',
        'guardian_relationship', 'child_first_language', 'child_second_language',
        'mother_occupation', 'mother_address', 'father_occupation', 'father_address',
        'emergency_contact_name', 'emergency_contact_relationship', 'place_of_birth_type',
        'mother_tongue', 'mother_tongue_other', 'other_dialects', 'vac_others',
        'physical_deformity', 'problems_with'
    ];

    protected $fillable = [
        'family_id', 'child_last_name', 'child_first_name', 'child_middle_name', 'child_suffix',
        'child_birthdate', 'child_age', 'child_sex', 'child_barangay', 'child_address',
        'mother_name', 'father_name', 'guardian_name', 'guardian_contact',
        'center_name', 'nutritional_status', 'health_condition', 'remarks', 'is_deleted',
        // New Registration Fields
        'guardian_relationship', 'is_registered', 'child_first_language', 'child_second_language',
        'guardian_email', 'mother_occupation', 'mother_address', 'mother_contact_home', 'mother_contact_work',
        'father_occupation', 'father_address', 'father_contact_home', 'father_contact_work',
        'emergency_contact_name', 'emergency_contact_relationship', 'emergency_contact_home', 'emergency_contact_work',
        // Form 2 Fields
        'birth_order', 'place_of_birth_type', 'mother_tongue', 'mother_tongue_other', 'other_dialects',
        'height_cm', 'weight_kg', 'child_has_items', 'vac_bcg', 'vac_dpt', 'vac_polio', 'vac_hepa',
        'vac_measles', 'vac_others', 'physical_deformity', 'problems_with', 'is_left_handed'
    ];
    protected $casts = ['child_birthdate' => 'date', 'is_deleted' => 'boolean'];

    public function family() { return $this->belongsTo(Faced::class, 'family_id', 'family_id'); }
    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute()
    {
        $fullName = "{$this->child_last_name}, {$this->child_first_name}";
        if ($this->child_middle_name !== null && trim($this->child_middle_name) !== '') {
            $fullName .= ", " . trim($this->child_middle_name);
        }
        return $fullName;
    }

    /**
     * Always compute age from child_birthdate so we never show stale/broken float values.
     */
    public function getChildAgeAttribute($value)
    {
        if ($this->child_birthdate) {
            try {
                return (int) Carbon::parse($this->child_birthdate)->age;
            } catch (\Exception $e) {
                // fall through to stored value
            }
        }
        return is_numeric($value) ? (int) $value : $value;
    }
}
