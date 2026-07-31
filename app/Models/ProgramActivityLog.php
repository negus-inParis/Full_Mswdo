<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramActivityLog extends Model
{
    // =========================================================================
    // TABLE CONFIGURATION
    // =========================================================================

    protected $table = 'program_activity_logs';

    /**
     * Activity logs are insert-only; disable updated_at.
     */
    public $timestamps = false;

    protected $fillable = [
        'program_id', 'user_id',
        'action', 'details', 'performed_at',
    ];

    protected $casts = [
        'performed_at' => 'datetime',
    ];

    // =========================================================================
    // CONSTANTS — Common action types
    // =========================================================================

    const ACTION_CREATED            = 'created';
    const ACTION_UPDATED            = 'updated';
    const ACTION_STATUS_CHANGED     = 'status_changed';
    const ACTION_BENEFICIARY_ADDED  = 'beneficiary_added';
    const ACTION_BENEFICIARY_REMOVED = 'beneficiary_removed';
    const ACTION_CLAIM_PROCESSED    = 'claim_processed';
    const ACTION_CLAIM_REVERTED     = 'claim_reverted';

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * The program this log belongs to.
     */
    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    }

    /**
     * The user who performed the action.
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // =========================================================================
    // FACTORY METHOD — Convenient way to create log entries
    // =========================================================================

    /**
     * Record a new activity log entry.
     *
     * @param  int         $programId
     * @param  string      $action     One of the ACTION_* constants
     * @param  string|null $details    Free-form description
     * @param  int|null    $userId     Defaults to current authenticated user
     * @return static
     */
    public static function record(int $programId, string $action, ?string $details = null, ?int $userId = null): static
    {
        return static::create([
            'program_id'   => $programId,
            'user_id'      => $userId ?? auth()->id(),
            'action'       => $action,
            'details'      => $details,
            'performed_at' => now(),
        ]);
    }
}
