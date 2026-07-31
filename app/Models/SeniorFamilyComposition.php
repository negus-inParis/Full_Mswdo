<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class SeniorFamilyComposition extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'senior_family_compositions';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'name', 'relationship', 'education'
    ];

    protected $fillable = [
        'senior_id',
        'name',
        'age',
        'sex',
        'status',
        'relationship',
        'education',
    ];

    public function senior()
    {
        return $this->belongsTo(Senior::class, 'senior_id', 'senior_id');
    }
}
