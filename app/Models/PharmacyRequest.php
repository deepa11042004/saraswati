<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PharmacyRequest extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'items',
        'prescription_path',
        'notes',
        'status',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
