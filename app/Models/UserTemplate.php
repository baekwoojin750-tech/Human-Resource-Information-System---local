<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * UserTemplate — stores per-account template files.
 *
 * Each user (admin or employee) can have their own version of each template type.
 * Templates are completely isolated per user — no cross-user access allowed.
 */
class UserTemplate extends Model
{
    protected $table = 'user_templates';

    protected $fillable = [
        'user_id',
        'user_type',
        'template_key',
        'file_path',
        'original_name',
        'mime_type',
        'size',
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    // ── Relationships ─────────────────────────────────────────────────────

    /**
     * Get the admin that owns this template (if user_type is 'admin').
     */
    public function admin(): BelongsTo
    {
        return $this->belongsTo(Admin::class, 'user_id');
    }

    /**
     * Get the employee that owns this template (if user_type is 'employee').
     */
    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'user_id');
    }

    // ── Static Helpers ────────────────────────────────────────────────────

    /**
     * All valid template keys — matches profile document types.
     */
    public static function allowedKeys(): array
    {
        return [
            'PDS',
            'WES',
            'SALN-1A',
            'SALN-1B',
            'SALN-1C',
            'IPCR',
            'LEAVE',
            'ELC',
            'SWORN',
            'LD',
            'ODP',
            'FTS',
        ];
    }

    /**
     * Human-readable label for each template key.
     */
    public static function label(string $key): string
    {
        return match ($key) {
            'PDS'     => 'Personal Data Sheet',
            'WES'     => 'Work Experience Sheet',
            'SALN-1A' => 'SALN 1-A',
            'SALN-1B' => 'SALN 1-B',
            'SALN-1C' => 'SALN 1-C',
            'IPCR'    => 'PSA-IPCR',
            'LEAVE'   => 'Leave Application',
            'ELC'     => 'Earned Leave Credit',
            'SWORN'   => 'Sworn Declaration',
            'LD'      => 'Learning and Development',
            'ODP'     => 'Oath of Data Privacy',
            'FTS'     => 'Request for Flexi Time Schedule',
            default   => $key,
        };
    }

    /**
     * Human-friendly file size (e.g. "1.2 MB").
     */
    public function formattedSize(): string
    {
        $bytes = $this->size ?? 0;
        if ($bytes < 1024)    return $bytes . ' B';
        if ($bytes < 1048576) return round($bytes / 1024, 1) . ' KB';
        return round($bytes / 1048576, 2) . ' MB';
    }

    // ── Scopes ────────────────────────────────────────────────────────────

    /**
     * Scope to get templates for a specific user.
     */
    public function scopeForUser($query, int $userId, string $userType)
    {
        return $query->where('user_id', $userId)->where('user_type', $userType);
    }

    /**
     * Scope to get a specific template type for a user.
     */
    public function scopeForUserAndKey($query, int $userId, string $userType, string $key)
    {
        return $query->forUser($userId, $userType)->where('template_key', strtoupper($key));
    }
}