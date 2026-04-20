<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SeniorOrganization extends Model
{
    protected $table = 'senior_organizations';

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
