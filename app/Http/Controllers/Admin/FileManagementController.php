<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\BaseFileManagementController;

class FileManagementController extends BaseFileManagementController
{
    protected function guardName(): string
    {
        return 'admin';
    }
}