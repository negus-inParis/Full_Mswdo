<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FacedAssistance extends Model
{
    protected $table = 'faced_assistance';
    protected $primaryKey = 'assistance_id';
    protected $fillable = [
        'family_id', 'date', 'assistance_type', 'description', 'cost', 'source', 'remarks',
    ];
    protected $casts = ['date' => 'date', 'cost' => 'decimal:2'];

    public function family()
    {
        return $this->belongsTo(Faced::class, 'family_id', 'family_id');
    }
}
