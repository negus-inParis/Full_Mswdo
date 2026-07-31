<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Traits\AutoCapitalizeStrings;

class FacedMember extends Model
{
    use AutoCapitalizeStrings;

    protected $table = 'faced_members';
    protected $primaryKey = 'member_id';

    /**
     * Attributes that should be automatically capitalized (Title Case) when saved.
     */
    protected $capitalizeAttributes = [
        'last_name', 'first_name', 'middle_name', 'suffix',
        'relationship', 'education', 'occupation'
    ];
    protected $fillable = [
        'family_id', 'last_name', 'first_name', 'middle_name', 'suffix',
        'relationship', 'birthdate', 'age', 'sex', 'civil_status',
        'education', 'occupation', 'monthly_income', 'remarks',
    ];
    protected $casts = ['birthdate' => 'date', 'age' => 'integer', 'monthly_income' => 'decimal:2'];

    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }
}
