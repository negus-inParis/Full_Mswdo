<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SoloParent extends Model
{
    protected $table = 'solo_parent';
    protected $primaryKey = 'solo_id';
    protected $fillable = [
        'family_id', 'solo_parent_id_no', 'last_name', 'first_name', 'middle_name', 'suffix',
        'birthdate', 'age', 'sex', 'civil_status', 'contact', 'barangay', 'address',
        'occupation', 'monthly_income', 'number_of_children', 'classification', 'category',
        'needs', 'remarks', 'is_deleted',
    ];
    protected $casts = ['birthdate' => 'date', 'monthly_income' => 'decimal:2', 'is_deleted' => 'boolean'];

    public function family() { return $this->belongsTo(Faced::class, 'family_id', 'family_id'); }
    public function scopeActive($q) { return $q->where('is_deleted', false); }
    public function getFullNameAttribute() { return trim("{$this->last_name}, {$this->first_name} {$this->middle_name}"); }
}
