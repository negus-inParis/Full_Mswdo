<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pwd extends Model
{
    protected $table = 'pwd';
    protected $primaryKey = 'pwd_id';
    protected $fillable = [
        'family_id', 'pwd_id_no', 'last_name', 'first_name', 'middle_name', 'suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'contact', 'barangay', 'address',
        'disability_type', 'cause_of_disability', 'occupation', 'education',
        'employment_status', 'organization', 'philhealth_no',
        'status', 'application_type', 'remarks', 'is_deleted',
    ];
    protected $casts = ['birthdate' => 'date', 'is_deleted' => 'boolean'];

    public function family() { return $this->belongsTo(Faced::class, 'family_id', 'family_id'); }
    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute() { return trim("{$this->last_name}, {$this->first_name} {$this->middle_name}"); }
}
