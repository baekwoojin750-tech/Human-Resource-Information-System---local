<?php

namespace App\Observers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class EmployeeObserver
{
    /**
     * Seed all required document slots when a new employee is created.
     * Slots are created with file_path = '' so the profile page shows
     * them as "missing" until the employee uploads the actual file.
     * Existing slots are never overwritten.
     */
    public function created(Employee $employee): void
    {
        self::seedSlots($employee->id);
    }

    /**
     * Clean up all document records and physical files when an employee
     * is deleted. Since we dropped the FK cascade, we handle this here
     * so nothing is left orphaned on disk or in the DB.
     */
    public function deleted(Employee $employee): void
    {
        self::purgeSlots($employee->id);
    }

    /**
     * Seed slots for a given employee_id.
     * Called by the observer and also by the backfill command.
     */
    public static function seedSlots(int $employeeId): void
    {
        foreach (EmployeeDocument::allowedKeys() as $key) {
            EmployeeDocument::firstOrCreate(
                [
                    'employee_id'   => $employeeId,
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
     * Delete all document DB rows and physical files for a given employee_id.
     * Called by the deleted() hook and also directly if needed.
     */
    public static function purgeSlots(int $employeeId): void
    {
        $docs = EmployeeDocument::where('employee_id', $employeeId)->get();

        foreach ($docs as $doc) {
            if ($doc->file_path !== '') {
                if (Storage::disk('local')->exists($doc->file_path)) {
                    Storage::disk('local')->delete($doc->file_path);
                }
            }
            $doc->delete();
        }

        Log::info('EmployeeObserver: purged documents', [
            'employee_id' => $employeeId,
            'count'       => $docs->count(),
        ]);
    }
}