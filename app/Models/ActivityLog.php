<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * ActivityLog
 *
 * Records every significant user action in the system for auditing
 * and the User Management activity tracker.
 *
 * Logged automatically by:
 *   - AuthController   → login, logout
 *   - TrackActivity    → create, update, delete (all modules, via middleware)
 *   - UserController   → user management actions
 *
 * -------------------------------------------------------------------------
 * Schema columns:
 *   user_id      - FK to users table (who performed the action)
 *   action       - one of: login | logout | create | update | delete
 *   module       - the system module: faced | aics | senior | pwd |
 *                  eccd | solo-parent | users | null (for auth events)
 *   description  - human-readable string, e.g. "Created a record in PWD"
 *   ip_address   - IPv4 or IPv6 of the request
 *   user_agent   - browser/client user agent string
 *   performed_at - exact timestamp of the action (uses APP_TIMEZONE)
 *   created_at   - Laravel auto-timestamp
 *   updated_at   - Laravel auto-timestamp
 * -------------------------------------------------------------------------
 */
class ActivityLog extends Model
{
    /**
     * Valid action identifiers. Kept here for reference — not enforced at
     * model level (validation happens at the controller/middleware level).
     */
    public const ACTION_LOGIN  = 'login';
    public const ACTION_LOGOUT = 'logout';
    public const ACTION_CREATE = 'create';
    public const ACTION_UPDATE = 'update';
    public const ACTION_DELETE = 'delete';

    protected $fillable = [
        'user_id',
        'action',
        'module',
        'description',
        'ip_address',
        'user_agent',
        'performed_at',
    ];

    protected $casts = [
        // Cast to Carbon so ->format(), ->diffForHumans(), etc. work correctly
        // and the app timezone (Asia/Manila) is applied automatically.
        'performed_at' => 'datetime',
    ];

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * The user who performed this action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // =========================================================================
    // STATIC HELPERS
    // =========================================================================

    /**
     * Convenience method to record an activity for the currently authenticated user.
     *
     * Usage examples:
     *   ActivityLog::log('login');
     *   ActivityLog::log('create', 'pwd', 'Created a new PWD record');
     *   ActivityLog::log('update', 'users', "Updated user: John Doe");
     *
     * @param  string       $action      One of the ACTION_* constants above
     * @param  string|null  $module      System module slug (e.g. 'pwd', 'aics')
     * @param  string|null  $description Human-readable description of the action
     * @return self                      The newly created ActivityLog instance
     */
    public static function log(
        string  $action,
        ?string $module      = null,
        ?string $description = null
    ): self {
        return self::create([
            'user_id'      => auth()->id(),
            'action'       => $action,
            'module'       => $module,
            'description'  => $description,
            'ip_address'   => request()->ip(),
            'user_agent'   => request()->userAgent(),
            // now() respects APP_TIMEZONE set in config/app.php
            'performed_at' => now(),
        ]);
    }
}
