<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EnrollmentDraft extends Model
{
    // =========================================================================
    // TABLE CONFIGURATION
    // =========================================================================

    protected $table = 'enrollment_drafts';

    protected $fillable = [
        'program_id', 'user_id',
        'enrollment_strategy', 'eligibility_type',
        'status',
        'filters', 'selection_data', 'exemption_data', 'summary_data',
        'expires_at',
    ];

    protected $casts = [
        'filters'        => 'array',
        'selection_data'  => 'array',
        'exemption_data'  => 'array',
        'summary_data'    => 'array',
        'expires_at'      => 'datetime',
    ];

    // =========================================================================
    // CONSTANTS — Statuses & Strategies
    // =========================================================================

    const STATUS_DRAFT     = 'draft';
    const STATUS_REVIEWING = 'reviewing';
    const STATUS_CONFIRMED = 'confirmed';
    const STATUS_CANCELLED = 'cancelled';
    const STATUS_EXPIRED   = 'expired';

    const STRATEGY_MANUAL          = 'manual';
    const STRATEGY_ENROLL_ALL      = 'enroll_all';
    const STRATEGY_ENROLL_FILTERED = 'enroll_filtered';
    const STRATEGY_ALL_EXCEPT      = 'enroll_all_except';
    const STRATEGY_FILTERED_EXCEPT = 'enroll_filtered_except';

    /**
     * All valid strategies.
     */
    public static function validStrategies(): array
    {
        return [
            self::STRATEGY_MANUAL,
            self::STRATEGY_ENROLL_ALL,
            self::STRATEGY_ENROLL_FILTERED,
            self::STRATEGY_ALL_EXCEPT,
            self::STRATEGY_FILTERED_EXCEPT,
        ];
    }

    /**
     * All valid statuses.
     */
    public static function validStatuses(): array
    {
        return [
            self::STATUS_DRAFT,
            self::STATUS_REVIEWING,
            self::STATUS_CONFIRMED,
            self::STATUS_CANCELLED,
            self::STATUS_EXPIRED,
        ];
    }

    /**
     * Strategies that support exemption mode.
     */
    public static function exemptionStrategies(): array
    {
        return [
            self::STRATEGY_ALL_EXCEPT,
            self::STRATEGY_FILTERED_EXCEPT,
        ];
    }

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

    public function auditLogs()
    {
        return $this->hasMany(EnrollmentAuditLog::class, 'enrollment_session_id')
                    ->latest('performed_at');
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    /**
     * Only active (non-terminal) drafts.
     */
    public function scopeActive($query)
    {
        return $query->whereIn('status', [self::STATUS_DRAFT, self::STATUS_REVIEWING]);
    }

    /**
     * Drafts that have passed their expiration.
     */
    public function scopeExpired($query)
    {
        return $query->where('status', self::STATUS_DRAFT)
                     ->whereNotNull('expires_at')
                     ->where('expires_at', '<', now());
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    /**
     * Whether this draft is still editable.
     */
    public function getIsEditableAttribute(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_REVIEWING]);
    }

    /**
     * Whether this strategy uses exemption mode.
     */
    public function getUsesExemptionsAttribute(): bool
    {
        return in_array($this->enrollment_strategy, self::exemptionStrategies());
    }

    /**
     * Human-readable strategy label.
     */
    public function getStrategyLabelAttribute(): string
    {
        return match ($this->enrollment_strategy) {
            self::STRATEGY_MANUAL          => 'Manual Selection',
            self::STRATEGY_ENROLL_ALL      => 'Enroll All Registry',
            self::STRATEGY_ENROLL_FILTERED => 'Enroll All Matching Filters',
            self::STRATEGY_ALL_EXCEPT      => 'Enroll All Except Exemptions',
            self::STRATEGY_FILTERED_EXCEPT => 'Enroll Filtered Except Exemptions',
            default                        => ucfirst($this->enrollment_strategy),
        };
    }

    /**
     * Human-readable status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_DRAFT     => 'Draft',
            self::STATUS_REVIEWING => 'Reviewing',
            self::STATUS_CONFIRMED => 'Confirmed',
            self::STATUS_CANCELLED => 'Cancelled',
            self::STATUS_EXPIRED   => 'Expired',
            default                => ucfirst($this->status),
        };
    }

    /**
     * Count of exempted records in the draft.
     */
    public function getExemptionCountAttribute(): int
    {
        $data = $this->exemption_data;
        return is_array($data) ? count($data) : 0;
    }
}
