<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class FacedAssistance extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'faced_assistance';
    protected $primaryKey = 'assistance_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'receiving_member', 'disaster_name', 'assistance_type', 'unit', 'provider',
        'source', 'remarks'
    ];

    protected $fillable = [
        'family_id', 'receiving_member', 'disaster_name', 'date', 'assistance_type', 'description', 'unit', 'quantity', 'cost', 'provider', 'source', 'remarks',
    ];
    protected $casts = ['date' => 'date', 'cost' => 'decimal:2'];

    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }
}
