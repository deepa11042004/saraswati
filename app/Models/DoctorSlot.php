<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DoctorSlot extends Model
{
    protected $fillable = [
        'doctor_id',
        'schedule_id',
        'slot_datetime',
        'status',
        'patient_id',
    ];

    protected $casts = [
        'slot_datetime' => 'datetime',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function schedule()
    {
        return $this->belongsTo(Schedule::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
}
