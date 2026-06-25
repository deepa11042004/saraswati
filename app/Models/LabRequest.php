<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'tests',
        'package',
        'prescription_path',
        'notes',
        'status',
    ];

    protected $casts = [
        'tests' => 'array',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
