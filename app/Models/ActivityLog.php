<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'action', 'description',
        'subject_type', 'subject_id', 'subject_name',
        'causer_type', 'causer_id', 'causer_name',
        'ip_address',
    ];

    public static function record(string $action, string $description, $causer, $subject = null): void
    {
        $causerType = $causer instanceof \App\Models\Admin ? 'admin' : 'employee';

        self::create([
            'action'       => $action,
            'description'  => $description,
            'subject_type' => $subject ? class_basename($subject) : null,
            'subject_id'   => $subject?->id,
            'subject_name' => $subject?->name ?? $subject?->original_name ?? null,
            'causer_type'  => $causerType,
            'causer_id'    => $causer->id,
            'causer_name'  => $causer->full_name ?? $causer->name,
            'ip_address'   => request()->ip(),
        ]);
    }
}