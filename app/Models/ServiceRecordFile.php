<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceRecordFile extends Model
{
    protected $fillable = [
        'service_record_id',
        'file_path',
        'original_name',
        'mime_type',
        'size',
        'file_type',
    ];

    // ── Relationships ─────────────────────────────────────────────────────────

    public function serviceRecord(): BelongsTo
    {
        return $this->belongsTo(ServiceRecord::class);
    }

    // ── Computed / Accessor Attributes ────────────────────────────────────────

    /**
     * Human-readable file size string (e.g. "1.2 MB").
     */
    public function getFormattedSizeAttribute(): string
    {
        $bytes = (int) $this->size;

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