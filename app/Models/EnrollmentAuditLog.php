<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentAuditLog extends Model
{
    // =========================================================================
    // TABLE CONFIGURATION
    // =========================================================================

    protected $table = 'enrollment_audit_logs';

    /**
     * Audit logs are insert-only; disable updated_at.
     */
    public $timestamps = false;

    protected $fillable = [
        'program_id', 'user_id', 'enrollment_session_id',
        'beneficiary_id', 'household_id',
        'action', 'entity_type', 'entity_id',
        'old_value', 'new_value',
        'reason', 'metadata',
        'performed_at',
    ];

    protected $casts = [
        'old_value'    => 'array',
        'new_value'    => 'array',
        'metadata'     => 'array',
        'performed_at' => 'datetime',
    ];

    // =========================================================================
    // CONSTANTS — Action types
    // =========================================================================

    const ACTION_STRATEGY_SELECTED   = 'strategy_selected';
    const ACTION_STRATEGY_CHANGED    = 'strategy_changed';
    const ACTION_FILTERS_APPLIED     = 'filters_applied';
    const ACTION_EXEMPTION_ADDED     = 'exemption_added';
    const ACTION_EXEMPTION_REMOVED   = 'exemption_removed';
    const ACTION_EXEMPTIONS_CLEARED  = 'exemptions_cleared';
    const ACTION_DRAFT_CREATED       = 'draft_created';
    const ACTION_DRAFT_CANCELLED     = 'draft_cancelled';
    const ACTION_ENROLLMENT_CONFIRMED = 'enrollment_confirmed';
    const ACTION_ENROLLMENT_ROLLED_BACK = 'enrollment_rolled_back';
    const ACTION_BENEFICIARY_ENROLLED = 'beneficiary_enrolled';
    const ACTION_DUPLICATE_WARNING    = 'duplicate_warning';

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function draft()
    {
        return $this->belongsTo(EnrollmentDraft::class, 'enrollment_session_id');
    }

    // =========================================================================
    // FACTORY METHOD — Convenient logging
    // =========================================================================

    /**
     * Record a new enrollment audit log entry.
     *
     * @param  int         $programId
     * @param  string      $action      One of the ACTION_* constants
     * @param  array       $options     Optional: entity_type, entity_id, old_value, new_value, reason, metadata, etc.
     * @return static
     */
    public static function record(int $programId, string $action, array $options = []): static
    {
        return static::create(array_merge([
            'program_id'   => $programId,
            'user_id'      => auth()->id(),
            'action'       => $action,
            'performed_at' => now(),
        ], $options));
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    /**
     * Human-readable action label.
     */
    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            self::ACTION_STRATEGY_SELECTED    => 'Strategy Selected',
            self::ACTION_STRATEGY_CHANGED     => 'Strategy Changed',
            self::ACTION_FILTERS_APPLIED      => 'Filters Applied',
            self::ACTION_EXEMPTION_ADDED      => 'Exemption Added',
            self::ACTION_EXEMPTION_REMOVED    => 'Exemption Removed',
            self::ACTION_EXEMPTIONS_CLEARED   => 'Exemptions Cleared',
            self::ACTION_DRAFT_CREATED        => 'Draft Created',
            self::ACTION_DRAFT_CANCELLED      => 'Draft Cancelled',
            self::ACTION_ENROLLMENT_CONFIRMED => 'Enrollment Confirmed',
            self::ACTION_ENROLLMENT_ROLLED_BACK => 'Enrollment Rolled Back',
            self::ACTION_BENEFICIARY_ENROLLED => 'Beneficiary Enrolled',
            self::ACTION_DUPLICATE_WARNING    => 'Duplicate Warning',
            default                           => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }
}
