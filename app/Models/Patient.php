<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $fillable = [
        'name', 'email', 'phone', 'gender', 'date_of_birth', 'address',
        'blood_group', 'medical_history', 'allergies',
        'emergency_contact_name', 'emergency_contact_phone', 'is_active',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'is_active' => 'boolean',
    ];

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    public function billings(): HasMany
    {
        return $this->hasMany(Billing::class);
    }

    /**
     * Get all of the patient's media (reports, scanned docs, etc.).
     */
    public function media()
    {
        return $this->morphMany(\Modules\Core\Models\Media::class, 'mediable');
    }
}
