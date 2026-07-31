<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramBeneficiary extends Model
{
    // =========================================================================
    // TABLE CONFIGURATION
    // =========================================================================

    protected $table = 'program_beneficiaries';

    protected $fillable = [
        'program_id', 'family_id', 'member_id',
        'claim_status', 'claimed_at', 'claimed_by',
        'amount_received', 'remarks', 'proof_path',
    ];

    protected $casts = [
        'claimed_at'      => 'datetime',
        'amount_received' => 'decimal:2',
    ];

    // =========================================================================
    // CONSTANTS — Claim statuses
    // =========================================================================

    const STATUS_PENDING      = 'pending';
    const STATUS_RECEIVED     = 'received';
    const STATUS_NOT_CLAIMED  = 'not_claimed';
    const STATUS_CANCELLED    = 'cancelled';
    const STATUS_DISQUALIFIED = 'disqualified';

    /**
     * All valid claim statuses for validation rules.
     */
    public static function validStatuses(): array
    {
        return [
            self::STATUS_PENDING,
            self::STATUS_RECEIVED,
            self::STATUS_NOT_CLAIMED,
            self::STATUS_CANCELLED,
            self::STATUS_DISQUALIFIED,
        ];
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * The program this beneficiary belongs to.
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    /**
     * The FACED family record (Head of Family).
     */
    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }

    /**
     * The specific household member (if individual-mode).
     * NULL means the Head of Family is the recipient.
     */
    public function member()
    {
        return $this->belongsTo(FacedMember::class, 'member_id', 'member_id');
    }

    /**
     * The staff member who processed the claim.
     */
    public function processor()
    {
        return $this->belongsTo(User::class, 'claimed_by');
    }

    // =========================================================================
    // SCOPES
    // =========================================================================

    /**
     * Filter by claim status.
     */
    public function scopeWithStatus($query, string $status)
    {
        return $query->where('claim_status', $status);
    }

    /**
     * Only claimed/received beneficiaries.
     */
    public function scopeClaimed($query)
    {
        return $query->where('claim_status', self::STATUS_RECEIVED);
    }

    /**
     * Only pending beneficiaries.
     */
    public function scopePending($query)
    {
        return $query->where('claim_status', self::STATUS_PENDING);
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    /**
     * Returns the display name of the recipient.
     * If member_id is set → member name. Otherwise → Head of Family name.
     */
    public function getRecipientNameAttribute(): string
    {
        if ($this->relationLoaded('member') && $this->member) {
            $m = $this->member;
            $name = "{$m->last_name}, {$m->first_name}";
            if ($m->middle_name) {
                $name .= ", {$m->middle_name}";
            }
            return $name;
        }

        if ($this->relationLoaded('family') && $this->family) {
            return $this->family->full_name;
        }

        return '—';
    }

    /**
     * Whether this beneficiary is the Head of Family (household-mode).
     */
    public function getIsHeadOfFamilyAttribute(): bool
    {
        return is_null($this->member_id);
    }

    /**
     * Human-readable claim status label.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->claim_status) {
            self::STATUS_PENDING      => 'Pending',
            self::STATUS_RECEIVED     => 'Received',
            self::STATUS_NOT_CLAIMED  => 'Not Claimed',
            self::STATUS_CANCELLED    => 'Cancelled',
            self::STATUS_DISQUALIFIED => 'Disqualified',
            default                   => ucfirst($this->claim_status),
        };
    }

    /**
     * CSS-friendly status color class.
     */
    public function getStatusColorAttribute(): string
    {
        return match ($this->claim_status) {
            self::STATUS_RECEIVED     => 'green',
            self::STATUS_PENDING      => 'yellow',
            self::STATUS_NOT_CLAIMED  => 'blue',
            self::STATUS_CANCELLED    => 'red',
            self::STATUS_DISQUALIFIED => 'gray',
            default                   => 'gray',
        };
    }
}
