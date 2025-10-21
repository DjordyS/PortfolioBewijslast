<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contractor extends Model
{
    use HasFactory;

    // Tabelnaam (optioneel)
    protected $table = 'contractors';

    // Velden die mass-assignment toestaan
    protected $fillable = [
        'contractor_code',
        'legal_name',
        'trade',
        'country',
    ];
        public function getRouteKeyName()
    {
        return 'contractor_code';
    }
}
