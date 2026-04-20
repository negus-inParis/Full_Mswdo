<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Eccd extends Model
{
    protected $table = 'eccd';
    protected $primaryKey = 'eccd_id';
    protected $fillable = [
        'family_id', 'child_last_name', 'child_first_name', 'child_middle_name', 'child_suffix',
        'child_birthdate', 'child_age', 'child_sex', 'child_barangay', 'child_address',
        'mother_name', 'father_name', 'guardian_name', 'guardian_contact',
        'center_name', 'nutritional_status', 'health_condition', 'remarks', 'is_deleted',
    ];
    protected $casts = ['child_birthdate' => 'date', 'is_deleted' => 'boolean'];

    public function family() { return $this->belongsTo(Faced::class, 'family_id', 'family_id'); }
    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute() { return trim("{$this->child_last_name}, {$this->child_first_name} {$this->child_middle_name}"); }
}
