<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class SeniorOrganization extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'senior_organizations';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'name', 'position', 'period'
    ];

    protected $fillable = [
        'senior_id',
        'name',
        'position',
        'period',
    ];

    public function senior()
    {
        return $this->belongsTo(Senior::class, 'senior_id', 'senior_id');
    }
}
