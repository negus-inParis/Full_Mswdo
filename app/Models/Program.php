<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Program extends Model
{
    // =========================================================================
    // TABLE CONFIGURATION
    // =========================================================================

    protected $table = 'programs';

    protected $fillable = [
        'name', 'slug', 'description',
        'program_type', 'assistance_mode',
        'status', 'priority',
        'start_date', 'end_date',
        'registration_start', 'registration_end',
        'banner_path', 'banner_position',
        'cover_path', 'cover_position',
        'icon', 'color', 'theme_colors',
        'eligibility_notes', 'requirements',
        'budget', 'supplier',
        'created_by',
    ];

    protected $casts = [
        'start_date'         => 'date',
        'end_date'           => 'date',
        'registration_start' => 'date',
        'registration_end'   => 'date',
        'budget'             => 'decimal:2',
        'banner_position'    => 'array',
        'cover_position'     => 'array',
        'theme_colors'       => 'array',
    ];

    // =========================================================================
    // CONSTANTS — Status & Mode enums for consistent referencing
    // =========================================================================

    const STATUS_DRAFT    = 'draft';
    const STATUS_ACTIVE   = 'active';
    const STATUS_CLOSED   = 'closed';
    const STATUS_ARCHIVED = 'archived';

    const MODE_HOUSEHOLD  = 'household';
    const MODE_INDIVIDUAL = 'individual';

    const PRIORITY_LOW    = 'low';
    const PRIORITY_NORMAL = 'normal';
    const PRIORITY_HIGH   = 'high';
    const PRIORITY_URGENT = 'urgent';

    // =========================================================================
    // BOOT — Auto-generate slug from name
    // =========================================================================

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($program) {
            if (empty($program->slug)) {
                $program->slug = static::generateUniqueSlug($program->name);
            }
        });
    }

    /**
     * Generate a unique slug for the program name.
     */
    protected static function generateUniqueSlug(string $name): string
    {
        $slug = Str::slug($name);
        $original = $slug;
        $count = 1;

        while (static::where('slug', $slug)->exists()) {
            $slug = $original . '-' . $count++;
        }

        return $slug;
    }

    // =========================================================================
    // RELATIONSHIPS
    // =========================================================================

    /**
     * All beneficiary enrollments for this program.
     */
    public function beneficiaries()
    {
        return $this->hasMany(ProgramBeneficiary::class, 'program_id');
    }

    /**
     * Activity log entries for this program.
     */
    public function activityLogs()
    {
        return $this->hasMany(ProgramActivityLog::class, 'program_id')->latest('performed_at');
    }

    /**
     * The user who created this program.
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Enrollment drafts (strategy engine sessions) for this program.
     */
    public function enrollmentDrafts()
    {
        return $this->hasMany(EnrollmentDraft::class, 'program_id');
    }

    /**
     * Enrollment audit logs for this program.
     */
    public function enrollmentAuditLogs()
    {
        return $this->hasMany(EnrollmentAuditLog::class, 'program_id')->latest('performed_at');
    }

    // =========================================================================
    // SCOPES — Chainable query filters
    // =========================================================================

    /**
     * Filter by status.
     */
    public function scopeStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Only active programs.
     */
    public function scopeActive($query)
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    /**
     * Only programs that are currently within their date range.
     */
    public function scopeCurrent($query)
    {
        $today = now()->toDateString();

        return $query->where(function ($q) use ($today) {
            $q->whereNull('start_date')->orWhere('start_date', '<=', $today);
        })->where(function ($q) use ($today) {
            $q->whereNull('end_date')->orWhere('end_date', '>=', $today);
        });
    }

    // =========================================================================
    // ACCESSORS
    // =========================================================================

    /**
     * Whether this program operates per household (head of family only).
     */
    public function getIsHouseholdModeAttribute(): bool
    {
        return $this->assistance_mode === self::MODE_HOUSEHOLD;
    }

    /**
     * Whether this program operates per individual.
     */
    public function getIsIndividualModeAttribute(): bool
    {
        return $this->assistance_mode === self::MODE_INDIVIDUAL;
    }

    /**
     * Count of beneficiaries who have received their claim.
     * Use withCount('beneficiaries') for list views to avoid N+1.
     */
    public function getClaimedCountAttribute(): int
    {
        if ($this->relationLoaded('beneficiaries')) {
            return $this->beneficiaries->where('claim_status', 'received')->count();
        }

        return $this->beneficiaries()->where('claim_status', 'received')->count();
    }

    /**
     * Public URL for the banner image, or null.
     */
    public function getBannerUrlAttribute(): ?string
    {
        return $this->banner_path ? asset('storage/' . $this->banner_path) : null;
    }

    /**
     * Public URL for the cover image, or null.
     */
    public function getCoverUrlAttribute(): ?string
    {
        return $this->cover_path ? asset('storage/' . $this->cover_path) : null;
    }
}
