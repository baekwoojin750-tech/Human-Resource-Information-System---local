<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\BaseFileManagementController;

class FileManagementController extends BaseFileManagementController
{
    protected function guardName(): string
    {
        return 'employee';
    }
}