<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ServiceRecord extends Model
{
    protected $fillable = [
        'title',
        'description',
        'date_issued',
        'status',
    ];

    protected $casts = [
        'date_issued' => 'date',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    /**
     * Polymorphic owner — either an Admin or an Employee.
     */
    public function recordable(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * All files attached to this service record.
     */
    public function files(): HasMany
    {
        return $this->hasMany(ServiceRecordFile::class);
    }

    // ── Computed / Accessor Attributes ────────────────────────────────────────

    /**
     * Number of files attached to this record.
     * Uses the already-loaded relationship if available (avoids N+1).
     */
    public function getFileCountAttribute(): int
    {
        return $this->relationLoaded('files')
            ? $this->files->count()
            : $this->files()->count();
    }

    /**
     * Total size of all files in bytes.
     */
    public function getTotalSizeAttribute(): int
    {
        return $this->relationLoaded('files')
            ? $this->files->sum('size')
            : $this->files()->sum('size');
    }

    /**
     * Human-readable total size string (e.g. "2.4 MB").
     */
    public function getFormattedTotalSizeAttribute(): string
    {
        $bytes = $this->total_size;

        if ($bytes >= 1_073_741_824) {
            return number_format($bytes / 1_073_741_824, 2) . ' GB';
        }
        if ($bytes >= 1_048_576) {
            return number_format($bytes / 1_048_576, 2) . ' MB';
        }
        if ($bytes >= 1_024) {
            return number_format($bytes / 1_024, 1) . ' KB';
        }

        return $bytes . ' B';
    }
}