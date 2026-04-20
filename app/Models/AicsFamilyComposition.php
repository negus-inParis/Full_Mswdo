<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AicsFamilyComposition extends Model
{
    protected $table = 'aics_family_compositions';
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
