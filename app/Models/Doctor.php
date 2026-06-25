<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Doctor extends Model
{
    protected $fillable = [
        'name',
        'title',
        'specialization',
        'department_id',
        'bio',
        'email',
        'phone',
        'photo',
        'work_days',
        'languages',
        'degrees',
        'is_active',
    ];

    protected $casts = [
        'work_days' => 'array',
        'languages' => 'array',
        'degrees' => 'array',
        'is_active' => 'boolean',
    ];

    /**
     * Get the department that owns the doctor.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }

    /**
     * Get the appointments for the doctor.
     */
    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class);
    }

    /**
     * Get the schedules for the doctor.
     */
    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    /**
     * Get the schedules for the doctor.
     */
    public function slots()
    {
        return $this->hasMany(DoctorSlot::class)->orderBy('slot_datetime');
    }

    /**
     * Get all of the doctor's media (certificates, profile pictures, etc.).
     */
    public function media()
    {
        return $this->morphMany(\Modules\Core\Models\Media::class, 'mediable');
    }
}
