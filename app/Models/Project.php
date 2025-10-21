<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use HasFactory;

    protected $table = 'projects';

    protected $fillable = [
        'project_code',
        'name',
        'status',
        'start_date',
    ];

    protected $casts = [
        'start_date' => 'date',
    ];
        public function getRouteKeyName()
    {
        return 'project_code';
    }
}
