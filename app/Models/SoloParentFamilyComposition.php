<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class SoloParentFamilyComposition extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'solo_parent_family_compositions';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'first_name', 'middle_name', 'last_name', 'relationship', 'educational_attainment', 'occupation'
    ];

    protected $fillable = [
        'solo_parent_id',
        'first_name',
        'middle_name',
        'last_name',
        'relationship',
        'age',
        'birth_date',
        'civil_status',
        'educational_attainment',
        'occupation',
        'monthly_income',
    ];

    public function soloParent()
    {
        return $this->belongsTo(SoloParent::class, 'solo_parent_id', 'solo_id');
    }
}
