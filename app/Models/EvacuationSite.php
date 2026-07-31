<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EvacuationSite extends Model
{
    protected $fillable = [
        'name',
        'type',
        'barangay',
        'latitude',
        'longitude',
        'capacity',
        'status',
        'contact_person',
        'contact_number',
        'address',
        'notes',
    ];

    protected $casts = [
        'latitude'  => 'decimal:7',
        'longitude' => 'decimal:7',
        'capacity'  => 'integer',
    ];

    /**
     * Scope: only active sites
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'Active');
    }

    /**
     * Available site types
     */
    public static function types(): array
    {
        return [
            'School',
            'Barangay Hall',
            'Church',
            'Gymnasium',
            'Covered Court',
            'Community Center',
            'Government Building',
            'Other',
        ];
    }

    /**
     * Available statuses
     */
    public static function statuses(): array
    {
        return ['Active', 'Inactive', 'Under Repair', 'Full Capacity'];
    }
}
