<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class AicsFamilyComposition extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'aics_family_compositions';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'first_name', 'middle_name', 'last_name', 'relationship', 'educational_attainment', 'occupation'
    ];

    protected $fillable = [
        'aics_id', 'first_name', 'middle_name', 'last_name', 'birth_date', 'sex', 
        'civil_status', 'relationship', 'educational_attainment', 'occupation', 'monthly_income'
    ];
    protected $casts = [
        'birth_date' => 'date',
        'monthly_income' => 'decimal:2'
    ];

    public function aics()
    {
        return $this->belongsTo(Aics::class, 'aics_id', 'aics_id');
    }
}
