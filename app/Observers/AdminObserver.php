<?php

namespace App\Observers;

use App\Models\Admin;
use App\Models\EmployeeDocument;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class AdminObserver
{
    /**
     * Seed all required document slots when a new admin is created.
     * Uses the 900000 + admin->id offset to avoid collision with
     * employee IDs and satisfy the UNSIGNED INT constraint on employee_id.
     */
    public function created(Admin $admin): void
    {
        self::seedSlots($admin->id);
    }

    /**
     * Clean up all document records and physical files when an admin
     * is deleted. Since we dropped the FK cascade, we handle this here
     * so nothing is left orphaned on disk or in the DB.
     */
    public function deleted(Admin $admin): void
    {
        self::purgeSlots($admin->id);
    }

    /**
     * Seed slots for a given admin ID.
     * Called by the observer and also by the backfill command.
     */
    public static function seedSlots(int $adminId): void
    {
        $storedId = 900000 + $adminId;

        foreach (EmployeeDocument::allowedKeys() as $key) {
            EmployeeDocument::firstOrCreate(
                [
                    'employee_id'   => $storedId,
                    'document_type' => $key,
                ],
                [
                    'file_path'     => '',
                    'original_name' => '',
                    'mime_type'     => '',
                    'size'          => 0,
                ]
            );
        }
    }

    /**
     * Delete all document DB rows and physical files for a given admin ID.
     * Called by the deleted() hook and also directly if needed.
     */
    public static function purgeSlots(int $adminId): void
    {
        $storedId = 900000 + $adminId;
        $docs     = EmployeeDocument::where('employee_id', $storedId)->get();

        foreach ($docs as $doc) {
            if ($doc->file_path !== '') {
                if (Storage::disk('local')->exists($doc->file_path)) {
                    Storage::disk('local')->delete($doc->file_path);
                }
            }
            $doc->delete();
        }

        Log::info('AdminObserver: purged documents', [
            'admin_id'    => $adminId,
            'stored_id'   => $storedId,
            'count'       => $docs->count(),
        ]);
    }
}