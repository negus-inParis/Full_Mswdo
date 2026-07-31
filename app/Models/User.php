<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role', 'is_active', 'avatar_type', 'avatar_path', 'accent_color', 'pet_type'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    // =========================================================================
    // CASTS
    // =========================================================================

    /**
     * Cast column types for automatic conversion.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'is_active'         => 'boolean',
        ];
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * All activity log entries belonging to this user.
     * Ordered by most recent first for convenient access.
     */
    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class)->latest('performed_at');
    }

    // =========================================================================
    // COMPUTED ATTRIBUTES (Accessors)
    // These hit the database — load via withCount / eager load where possible.
    // =========================================================================

    /**
     * Total number of times this user has logged in.
     * Prefer using withCount('activityLogs') on the query when listing many users.
     */
    public function getLoginCountAttribute(): int
    {
        // If already loaded via eager loading, filter in memory to avoid extra queries.
        if ($this->relationLoaded('activityLogs')) {
            return $this->activityLogs->where('action', 'login')->count();
        }

        return $this->activityLogs()->where('action', 'login')->count();
    }

    /**
     * The most recent login log entry (full ActivityLog model).
     * Returns null if the user has never logged in.
     */
    public function getLastLoginAttribute(): ?ActivityLog
    {
        if ($this->relationLoaded('activityLogs')) {
            return $this->activityLogs->where('action', 'login')->first();
        }

        return $this->activityLogs()->where('action', 'login')->first();
    }

    /**
     * The most recent logout log entry (full ActivityLog model).
     * Returns null if the user has never logged out.
     */
    public function getLastLogoutAttribute(): ?ActivityLog
    {
        if ($this->relationLoaded('activityLogs')) {
            return $this->activityLogs->where('action', 'logout')->first();
        }

        return $this->activityLogs()->where('action', 'logout')->first();
    }

    /**
     * Whether the user is currently considered "online".
     *
     * Logic: user is online if their last login timestamp is
     * more recent than their last logout timestamp (or if they
     * have logged in but never logged out).
     *
     * NOTE: This is a best-effort heuristic — it does not use
     * real-time session tracking.
     */
    public function getIsOnlineAttribute(): bool
    {
        // Use eager-loaded relation to avoid N+1 queries in list views
        if ($this->relationLoaded('activityLogs')) {
            $lastLogin  = $this->activityLogs->where('action', 'login')->first();
            $lastLogout = $this->activityLogs->where('action', 'logout')->first();
        } else {
            $lastLogin  = $this->activityLogs()->where('action', 'login')->first();
            $lastLogout = $this->activityLogs()->where('action', 'logout')->first();
        }

        if (! $lastLogin) {
            return false; // Never logged in
        }

        if (! $lastLogout) {
            return true;  // Logged in, never logged out
        }

        // Both are Carbon instances — compare reliably
        return $lastLogin->performed_at->greaterThan($lastLogout->performed_at);
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    /**
     * Returns true if this user has the Admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'Admin';
    }
}
