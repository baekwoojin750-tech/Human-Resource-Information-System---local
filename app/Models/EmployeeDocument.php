<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * EmployeeDocument — tracks the required profile documents for each employee.
 *
 * This model is for the PROFILE page document grid (PDS, WES, SALN-1A … FTS).
 * It is NOT used for general file management — that uses the File model instead.
 *
 * Admin files are managed via Admin\FileManagementController → File model.
 * Employee files are managed via Employee\FileManagementController → File model.
 */
class EmployeeDocument extends Model
{
    protected $table = 'employee_documents';

    protected $fillable = [
        'employee_id',
        'document_type',   // one of the valid profile document keys
        'file_path',       // path inside 'local' disk (storage/app/private)
        'original_name',   // filename the employee uploaded
        'mime_type',
        'size',            // bytes
    ];

    protected $casts = [
        'size' => 'integer',
    ];

    // ── Relationships ─────────────────────────────────────────────────────

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class, 'employee_id');
    }

    // ── Static Helpers ────────────────────────────────────────────────────

    /**
     * All valid document keys — matches exactly what the profile blade sends.
     * Used for validation whitelisting in ProfileController.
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
     * Human-readable label for each key.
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
}