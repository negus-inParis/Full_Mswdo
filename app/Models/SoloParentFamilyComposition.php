<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoloParentFamilyComposition extends Model
{
    protected $table = 'solo_parent_family_compositions';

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
