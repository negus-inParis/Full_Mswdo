<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Faced extends Model
{
    protected $table = 'faced';
    protected $primaryKey = 'family_id';

    protected $fillable = [
        'last_name', 'first_name', 'middle_name', 'suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'religion',
        'education', 'occupation', 'monthly_income',
        'contact_primary', 'contact_secondary',
        'barangay', 'purok', 'address',
        'id_type', 'id_number', 'philhealth_no', 'fourps_no',
        'remarks', 'is_deleted',
    ];

    protected $casts = [
        'birthdate' => 'date',
        'monthly_income' => 'decimal:2',
        'is_deleted' => 'boolean',
    ];

    public function members()
    {
        return $this->hasMany(FacedMember::class, 'family_id', 'family_id');
    }

    public function assistance()
    {
        return $this->hasMany(FacedAssistance::class, 'family_id', 'family_id');
    }

    public function aics()
    {
        return $this->hasMany(Aics::class, 'family_id', 'family_id');
    }

    public function seniors()
    {
        return $this->hasMany(Senior::class, 'family_id', 'family_id');
    }

    public function soloParents()
    {
        return $this->hasMany(SoloParent::class, 'family_id', 'family_id');
    }

    public function eccd()
    {
        return $this->hasMany(Eccd::class, 'family_id', 'family_id');
    }

    public function pwd()
    {
        return $this->hasMany(Pwd::class, 'family_id', 'family_id');
    }

    public function getFullNameAttribute()
    {
        return trim("{$this->last_name}, {$this->first_name} {$this->middle_name}");
    }

    public function scopeActive($query)
    {
        return $query->where('is_deleted', false);
    }
}
