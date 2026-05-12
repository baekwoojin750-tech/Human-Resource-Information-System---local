<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserTemplateController;
use App\Http\Controllers\CollaboraController;
use App\Http\Controllers\WopiController;
use App\Http\Controllers\ServiceRecordController;
use App\Http\Controllers\Admin\UserManagementController;
use App\Http\Controllers\Admin\FileManagementController as AdminFileController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\ArchivedController as AdminArchivedController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\PositionController;
use App\Http\Controllers\Employee\FileManagementController as EmployeeFileController;
use App\Http\Controllers\Employee\ArchivedController as EmployeeArchivedController;



// ── Public Routes ─────────────────────────────────────────────────────────────
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/deactivated', fn () => view('auth.deactivated'))->name('deactivated');

// ── Admin Routes ──────────────────────────────────────────────────────────────
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth.admin'])
    ->group(function () {

        Route::get('/', fn () => redirect()->route('admin.profile'));

        Route::get('/profile', [ProfileController::class, 'index'])       ->name('profile');
        Route::put('/profile', [ProfileController::class, 'updateAdmin']) ->name('profile.update');
        Route::get('/profile/documents/{type}/collabora-view', [ProfileController::class, 'viewDocumentCollaboraAdmin'])->name('profile.document.collabora-view');

        Route::post('/profile/documents',                [ProfileController::class, 'uploadDocumentAdmin'])  ->name('profile.document.upload');
        Route::get('/profile/documents/{type}/download', [ProfileController::class, 'downloadDocumentAdmin'])->name('profile.document.download');
        Route::get('/profile/documents/{type}/view',     [ProfileController::class, 'viewDocumentAdmin'])    ->name('profile.document.view');
        Route::delete('/profile/documents/{id}',         [ProfileController::class, 'deleteDocumentByIdAdmin'])->name('profile.document.delete-by-id')->where('id', '[0-9]+');
        Route::delete('/profile/documents/{type}',       [ProfileController::class, 'deleteDocumentAdmin'])  ->name('profile.document.delete');

        Route::get('/profile/documents/{key}/files', [ProfileController::class, 'getDocumentFilesAdmin']) ->name('profile.document.files');

        Route::resource('users', UserManagementController::class)->names('users')->parameters(['users' => 'user']);
        Route::patch('users/{user}/status', [UserManagementController::class, 'toggleStatus'])    ->name('users.toggleStatus');
        Route::get('users/{user}/files', [UserManagementController::class, 'getUserFiles'])    ->name('users.files');
        Route::get('users/{user}/files/{type}/download', [UserManagementController::class, 'downloadUserFile'])->name('users.files.download');
        Route::get('users/{user}/files/{type}/preview', [UserManagementController::class, 'previewUserFile'])->name('users.files.preview');
        Route::get('users/{user}/files/{type}/collabora', [UserManagementController::class, 'collaboraUserFile'])->name('users.files.collabora');

        Route::resource('departments', DepartmentController::class)->names('departments');
        Route::resource('positions',   PositionController::class)->names('positions');
        Route::get('/api/positions/by-department/{departmentId}', [PositionController::class, 'byDepartment'])
            ->name('api.positions.by-department');

        Route::get('/files',                [AdminFileController::class, 'index'])         ->name('files.index');
        Route::post('/files/upload',        [AdminFileController::class, 'upload'])        ->name('files.upload');
        Route::post('/files/folder',        [AdminFileController::class, 'createFolder'])  ->name('files.folder.create');
        Route::delete('/files/{id}',        [AdminFileController::class, 'destroy'])       ->name('files.destroy');
        Route::delete('/files/folder/{id}', [AdminFileController::class, 'destroyFolder']) ->name('files.folder.destroy');
        Route::get('/files/{id}/download',  [AdminFileController::class, 'download'])      ->name('files.download');
        Route::get('/files/{id}/preview',   [AdminFileController::class, 'preview'])       ->name('files.preview');
        Route::get('/files/{id}/view',      [AdminFileController::class, 'view'])          ->name('files.view');
        Route::post('/files/{id}/archive',  [AdminFileController::class, 'archive'])       ->name('files.archive');
        Route::post('/files/{id}/rename',   [AdminFileController::class, 'rename'])        ->name('files.rename');
        Route::post('/files/{id}/copy',     [AdminFileController::class, 'copy'])          ->name('files.copy');

        Route::get('/archived',               [AdminArchivedController::class, 'archiveIndex'])   ->name('archived.index');
        Route::post('/archived/{id}/restore', [AdminArchivedController::class, 'restore'])        ->name('archived.restore');
        Route::delete('/archived/{id}',       [AdminArchivedController::class, 'archiveDestroy']) ->name('archived.destroy');

        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');

        // ── Learning & Development (Admin) ────────────────────────────────────
        Route::get('/learning-development',        [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'index'])
            ->name('learning-development.index');
        Route::post('/learning-development',       [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'store'])
            ->name('learning-development.store');
        Route::get('/learning-development/export', [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'export'])
            ->name('learning-development.export');

        // ↓↓ bulk-delete must be before the {learningDevelopment} wildcard routes ↓↓
        Route::post('/learning-development/bulk-delete', [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'bulkDestroy'])
            ->name('learning-development.bulk-destroy');

        Route::get('/learning-development/{learningDevelopment}/edit', [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'edit'])
            ->name('learning-development.edit');
        Route::put('/learning-development/{learningDevelopment}',    [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'update'])
            ->name('learning-development.update');
        Route::delete('/learning-development/{learningDevelopment}', [App\Http\Controllers\Admin\LearningDevelopmentController::class, 'destroy'])
            ->name('learning-development.destroy');

        // ── Service Records (Admin) ───────────────────────────────────────────
        // IMPORTANT: static-segment routes (files/{fileId}) must come BEFORE
        // the wildcard {recordId} route so Laravel doesn't swallow "files" as an ID.
        Route::get('/service-records',                         [ServiceRecordController::class, 'getUserServiceRecords'])->name('service-records.index');
        Route::post('/service-records',                        [ServiceRecordController::class, 'store'])               ->name('service-records.store');
        Route::get('/service-records/files/{fileId}/download', [ServiceRecordController::class, 'downloadFile'])        ->name('service-records.files.download');
        Route::get('/service-records/files/{fileId}/view',     [ServiceRecordController::class, 'viewFile'])            ->name('service-records.files.view');
        Route::delete('/service-records/files/{fileId}',       [ServiceRecordController::class, 'deleteFile'])          ->name('service-records.files.delete');
        Route::get('/service-records/{recordId}/files',        [ServiceRecordController::class, 'getRecordFiles'])      ->name('service-records.record.files');
        Route::post('/service-records/{recordId}/files',       [ServiceRecordController::class, 'uploadFile'])          ->name('service-records.files.upload');
        Route::delete('/service-records/{recordId}',           [ServiceRecordController::class, 'delete'])              ->name('service-records.delete');
    });

// ── Employee Routes ───────────────────────────────────────────────────────────
Route::prefix('employee')
    ->name('employee.')
    ->middleware(['auth.employee'])
    ->group(function () {

        Route::get('/', fn () => redirect()->route('employee.profile'));

        Route::get('/profile',  [ProfileController::class, 'index'])          ->name('profile');
        Route::put('/profile',  [ProfileController::class, 'updateEmployee']) ->name('profile.update');

        Route::post('/profile/documents',               [ProfileController::class, 'uploadDocument'])  ->name('profile.document.upload');
        Route::get('/profile/documents/{type}/download',[ProfileController::class, 'downloadDocument'])->name('profile.document.download');
        Route::get('/profile/documents/{type}/view',    [ProfileController::class, 'viewDocument'])    ->name('profile.document.view');
        Route::delete('/profile/documents/{type}',      [ProfileController::class, 'deleteDocument'])  ->name('profile.document.delete');

        Route::get('/profile/documents/{type}/collabora-view', [ProfileController::class, 'viewDocumentCollabora'])->name('profile.document.collabora-view');

        Route::get('/profile/documents/{key}/files', [ProfileController::class, 'getDocumentFiles']) ->name('profile.document.files');

        Route::get('/files',                [EmployeeFileController::class, 'index'])         ->name('files.index');
        Route::post('/files/upload',        [EmployeeFileController::class, 'upload'])        ->name('files.upload');
        Route::post('/files/folder',        [EmployeeFileController::class, 'createFolder'])  ->name('files.folder.create');
        Route::delete('/files/{id}',        [EmployeeFileController::class, 'destroy'])       ->name('files.destroy');
        Route::delete('/files/folder/{id}', [EmployeeFileController::class, 'destroyFolder']) ->name('files.folder.destroy');
        Route::get('/files/{id}/download',  [EmployeeFileController::class, 'download'])      ->name('files.download');
        Route::get('/files/{id}/preview',   [EmployeeFileController::class, 'preview'])       ->name('files.preview');
        Route::get('/files/{id}/view',      [EmployeeFileController::class, 'view'])          ->name('files.view');
        Route::post('/files/{id}/archive',  [EmployeeFileController::class, 'archive'])       ->name('files.archive');
        Route::post('/files/{id}/rename',   [EmployeeFileController::class, 'rename'])        ->name('files.rename');
        Route::post('/files/{id}/copy',     [EmployeeFileController::class, 'copy'])          ->name('files.copy');

        Route::get('/archived',               [EmployeeArchivedController::class, 'archiveIndex'])   ->name('archived.index');
        Route::post('/archived/{id}/restore', [EmployeeArchivedController::class, 'restore'])        ->name('archived.restore');
        Route::delete('/archived/{id}',       [EmployeeArchivedController::class, 'archiveDestroy']) ->name('archived.destroy');

        // ── Learning & Development (Employee) ─────────────────────────────────
        Route::get('/learning-development', [App\Http\Controllers\Employee\LearningDevelopmentController::class, 'index'])
            ->name('learning-development.index');
        Route::post('/learning-development', [App\Http\Controllers\Employee\LearningDevelopmentController::class, 'store'])
            ->name('learning-development.store');

        // ↓↓ bulk-delete must be before the {learningDevelopment} wildcard routes ↓↓
        Route::post('/learning-development/bulk-delete', [App\Http\Controllers\Employee\LearningDevelopmentController::class, 'bulkDestroy'])
            ->name('learning-development.bulk-destroy');

        Route::put('/learning-development/{learningDevelopment}', [App\Http\Controllers\Employee\LearningDevelopmentController::class, 'update'])
            ->name('learning-development.update');
        Route::delete('/learning-development/{learningDevelopment}', [App\Http\Controllers\Employee\LearningDevelopmentController::class, 'destroy'])
            ->name('learning-development.destroy');

        // ── Service Records (Employee) ────────────────────────────────────────
        // IMPORTANT: static-segment routes (files/{fileId}) must come BEFORE
        // the wildcard {recordId} route so Laravel doesn't swallow "files" as an ID.
        Route::get('/service-records',                         [ServiceRecordController::class, 'getUserServiceRecords'])->name('service-records.index');
        Route::post('/service-records',                        [ServiceRecordController::class, 'store'])               ->name('service-records.store');
        Route::get('/service-records/files/{fileId}/download', [ServiceRecordController::class, 'downloadFile'])        ->name('service-records.files.download');
        Route::get('/service-records/files/{fileId}/view',     [ServiceRecordController::class, 'viewFile'])            ->name('service-records.files.view');
        Route::delete('/service-records/files/{fileId}',       [ServiceRecordController::class, 'deleteFile'])          ->name('service-records.files.delete');
        Route::get('/service-records/{recordId}/files',        [ServiceRecordController::class, 'getRecordFiles'])      ->name('service-records.record.files');
        Route::post('/service-records/{recordId}/files',       [ServiceRecordController::class, 'uploadFile'])          ->name('service-records.files.upload');
        Route::delete('/service-records/{recordId}',           [ServiceRecordController::class, 'delete'])              ->name('service-records.delete');
    });

// ── Collabora Document Editor Routes ──────────────────────────────────────────
// NOTE: Auth is handled inside UserTemplateController::getCurrentUser()
// which checks both admin and employee guards directly.
Route::prefix('collabora')
    ->name('collabora.')
    ->middleware(['web'])
    ->group(function () {

        // ── File-manager file viewer/editor (used by index_blade) ─────────────
        // IMPORTANT: These must be declared BEFORE the wildcard user-template
        // routes to prevent {userId} from swallowing the literal "viewer"
        // or "editor" segment.
        Route::get('/viewer/{id}',
            [CollaboraController::class, 'viewerById'])
            ->name('viewer.by.id');

        Route::get('/editor/{id}',
            [CollaboraController::class, 'editorById'])
            ->name('editor.by.id');

        // ── User template editor/viewer/download routes ───────────────────────
        Route::get('/user-template/{userId}/{userType}/{key}/editor',
            [CollaboraController::class, 'editorUserTemplate'])
            ->name('user-template.editor');

        Route::get('/user-template/{userId}/{userType}/{key}/viewer',
            [CollaboraController::class, 'viewerUserTemplate'])
            ->name('user-template.viewer');

        // View route with fallback to default template if user has none uploaded
        Route::get('/user-template/{userId}/{userType}/{key}/view',
            [UserTemplateController::class, 'view'])
            ->name('user-template.view');

        Route::get('/user-template/{userId}/{userType}/{key}/download',
            [UserTemplateController::class, 'download'])
            ->name('user-template.download');

        // ── Serve documents to Collabora ──────────────────────────────────────

        // Serve a file-manager file by ID to Collabora.
        Route::get('/document/{id}',
            [CollaboraController::class, 'serveFileById'])
            ->name('document');

        // Serve a user-template document file to Collabora.
        Route::get('/document/template/{userId}/{userType}/{key}',
            [CollaboraController::class, 'serveDocument'])
            ->name('document.template');

        // Serve a default template file to Collabora.
        Route::get('/document/default/{key}',
            [CollaboraController::class, 'serveDefaultDocument'])
            ->name('document.default');

        // Serve a file-manager file to Collabora.
        // IMPORTANT: Must be declared BEFORE the wildcard document/{userId}/...
        // route, otherwise "file" gets matched as a {userId}.
        Route::get('/document/file/{filePath}',
            [CollaboraController::class, 'serveFilePath'])
            ->name('document.path');

        // Save: receives the edited document and persists it to storage.
        Route::post('/save',
            [CollaboraController::class, 'save'])
            ->name('save');

        // ── Legacy / fallback view routes ─────────────────────────────────────
        Route::get('/view/{fileId?}',
            [CollaboraController::class, 'view'])
            ->name('view');
    });

// ── WOPI Host Routes (called server-to-server by Collabora Online) ─────────────
// These routes MUST NOT have auth middleware — Collabora calls them directly
// from inside the Docker network using the internal nginx URL.
// Security is handled via short-lived UUID tokens stored in the Laravel cache.
Route::prefix('wopi')
    ->name('wopi.')
    ->middleware(['web'])
    ->group(function () {

        // CheckFileInfo — called first by Collabora to get file metadata
        Route::get('/files/{token}',
            [WopiController::class, 'checkFileInfo'])
            ->name('files.info');

        // GetFile — called by Collabora to download the document
        Route::get('/files/{token}/contents',
            [WopiController::class, 'getFileContents'])
            ->name('files.contents');

        // PutFile — called by Collabora to save changes after editing
        Route::post('/files/{token}/contents',
            [WopiController::class, 'putFileContents'])
            ->name('files.save');
    });

// Per-document ID routes for profile uploads
Route::middleware('auth:employee')->group(function () {
    Route::get('employee/profile/documents/download-by-id/{id}', [App\Http\Controllers\ProfileController::class, 'downloadDocumentById'])->name('employee.profile.document.download.by-id');
    Route::get('employee/profile/documents/view-by-id/{id}',     [App\Http\Controllers\ProfileController::class, 'viewDocumentById'])->name('employee.profile.document.view.by-id');
});

Route::middleware('auth:admin')->group(function () {
    Route::get('admin/profile/documents/download-by-id/{id}', [App\Http\Controllers\ProfileController::class, 'downloadDocumentByIdAdmin'])->name('admin.profile.document.download.by-id');
    Route::get('admin/profile/documents/view-by-id/{id}',     [App\Http\Controllers\ProfileController::class, 'viewDocumentByIdAdmin'])->name('admin.profile.document.view.by-id');
});

Route::delete('employee/profile/documents/{id}', [App\Http\Controllers\ProfileController::class, 'deleteDocumentById'])->name('employee.profile.document.delete-by-id')->middleware('auth:employee');
Route::delete('admin/profile/documents/{id}', [App\Http\Controllers\ProfileController::class, 'deleteDocumentByIdAdmin'])->name('admin.profile.document.delete-by-id')->middleware('auth:admin');