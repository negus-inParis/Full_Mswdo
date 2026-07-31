<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

/**
 * Senior Citizen Model
 *
 * Represents a registered senior citizen under the Office of Senior
 * Citizens Affairs (OSCA). Each record follows the OSCA Registration
 * Form No. 1 structure.
 *
 * TRASH SYSTEM:
 *   When status is set to 'DECEASED', trashed_at is automatically set.
 *   Records with trashed_at > 30 days are purged by `senior:purge-deceased`.
 *   Admin can restore a record by clearing trashed_at and resetting status.
 */
class Senior extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'senior';
    protected $primaryKey = 'senior_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'last_name', 'first_name', 'middle_name', 'suffix',
        'barangay', 'purok', 'address', 'pension_type', 'health_condition', 'disability',
        'emergency_contact_name', 'citizenship', 'place_of_birth',
        'educational_attainment', 'skills', 'occupation',
        'spouse_name', 'spouse_occupation', 'spouse_address'
    ];

    protected $fillable = [
        'family_id', 'osca_id', 'last_name', 'first_name', 'middle_name', 'suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'contact', 'barangay', 'purok', 'address',
        'philhealth_no', 'pension_type', 'pension_amount', 'health_condition', 'disability',
        'emergency_contact_name', 'emergency_contact_no', 'status', 'remarks', 'is_deleted',
        // OSCA Form fields
        'date_of_registration', 'height', 'citizenship', 'place_of_birth', 'weight',
        'educational_attainment', 'skills', 'occupation', 'annual_income', 'tin',
        'spouse_name', 'spouse_occupation', 'spouse_address', 'last_renewal_date',
        // Trash system
        'trashed_at',
    ];

    protected $casts = [
        'birthdate'            => 'date',
        'pension_amount'       => 'decimal:2',
        'is_deleted'           => 'boolean',
        'date_of_registration' => 'date',
        'last_renewal_date'    => 'date',
        'trashed_at'           => 'datetime',
    ];

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }

    public function familyCompositions()
    {
        return $this->hasMany(SeniorFamilyComposition::class, 'senior_id', 'senior_id');
    }

    public function organizations()
    {
        return $this->hasMany(SeniorOrganization::class, 'senior_id', 'senior_id');
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    /**
     * Active records: not soft-deleted AND not in the trash (deceased > 30 days).
     * Records that are deceased but < 30 days old still appear in the trash view,
     * not in the active list.
     */
    public function scopeActive($q)
    {
        return $q->where('is_deleted', false)->whereNull('trashed_at');
    }

    /**
     * Trashed records: deceased citizens awaiting permanent deletion.
     * These have trashed_at set and is_deleted = false.
     */
    public function scopeTrashed($q)
    {
        return $q->where('is_deleted', false)->whereNotNull('trashed_at');
    }

    /**
     * Records that have been trashed for more than 30 days.
     * Used by the purge command.
     */
    public function scopeExpiredTrash($q)
    {
        return $q->whereNotNull('trashed_at')
                 ->where('trashed_at', '<=', now()->subDays(30));
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    public function getFullNameAttribute()
    {
        $fullName = "{$this->last_name}, {$this->first_name}";
        if ($this->middle_name !== null && trim($this->middle_name) !== '') {
            $fullName .= ", " . trim($this->middle_name);
        }
        return $fullName;
    }

    /**
     * Days remaining before this trashed record is permanently deleted.
     * Returns null if not trashed.
     */
    public function getDaysUntilPurgeAttribute(): ?int
    {
        if (! $this->trashed_at) {
            return null;
        }

        $daysElapsed = $this->trashed_at->diffInDays(now());
        return max(0, 30 - $daysElapsed);
    }
}
