<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Schedule extends Model
{
    protected $fillable = [
        'doctor_id',
        'department_id',
        'day_of_week',
        'start_time',
        'end_time',
        'service_name',
        'room_number',
        'slot_duration',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'slot_duration' => 'integer',
    ];

    /**
     * Get the doctor for the schedule.
     */
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    /**
     * Get the department for the schedule.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
