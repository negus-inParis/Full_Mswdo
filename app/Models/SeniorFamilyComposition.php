<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeniorFamilyComposition extends Model
{
    protected $table = 'senior_family_compositions';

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
