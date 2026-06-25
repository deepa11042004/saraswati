<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LabPackage extends Model
{
    protected $fillable = ['code', 'label', 'price', 'tests'];

    protected $casts = [
        'tests' => 'array',
    ];
}
