<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacedMember extends Model
{
    protected $table = 'faced_members';
    protected $primaryKey = 'member_id';
    protected $fillable = [
        'family_id', 'last_name', 'first_name', 'middle_name', 'suffix',
        'relationship', 'birthdate', 'age', 'sex', 'civil_status',
        'education', 'occupation', 'monthly_income', 'remarks',
    ];
    protected $casts = ['birthdate' => 'date', 'monthly_income' => 'decimal:2'];

    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }
}
