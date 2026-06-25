<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appointment extends Model
{
    protected $fillable = [
        'department_id',
        'doctor_id',
        'patient_name',
        'patient_email',
        'patient_phone',
        'patient_type',
        'appointment_date',
        'message',
        'status',
    ];

    protected $casts = [
        'appointment_date' => 'datetime',
    ];

    /**
     * Get the department for the appointment.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the doctor for the appointment.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }
}
