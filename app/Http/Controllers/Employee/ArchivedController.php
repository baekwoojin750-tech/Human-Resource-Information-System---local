<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\BaseFileManagementController;

/**
 * Archive routes for employees are handled by BaseFileManagementController.
 * This class exists only to satisfy the route/namespace binding.
 * Methods: archiveIndex(), restore($id), archiveDestroy($id)
 */
class ArchivedController extends BaseFileManagementController
{
    protected function guardName(): string
    {
        return 'employee';
    }
}