<?php

namespace Modules\Core\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Media extends Model
{
    protected $table = 'media';
    
    protected $fillable = [
        'mediable_id',
        'mediable_type',
        'file_name',
        'file_path',
        'file_type',
        'file_size',
        'collection_name',
    ];

    /**
     * Get the parent mediable model (Doctor, Patient, etc.).
     */
    public function mediable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * Get the full public URL for the media file.
     */
    public function getUrlAttribute(): string
    {
        return asset($this->file_path);
    }
}
