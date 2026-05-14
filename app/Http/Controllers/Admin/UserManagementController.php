<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Department;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use App\Models\Position;
use App\Models\ServiceRecordFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class UserManagementController extends Controller
{
    // =========================================================================
    // HELPERS
    // =========================================================================

    private function adminStoredId(int $adminId): int
    {
        return 900000 + $adminId;
    }

    private function canManageElc(): bool
    {
        return EmployeeDocument::isElcManager(Auth::guard('admin')->user());
    }

    /**
     * Resolve user by EXPLICIT type first (avoids ID collision between
     * the admins and employees tables, which both auto-increment from 1).
     *
     * Pass $type = 'admin' | 'employee' when known; falls back to the
     * old try-employee-first behaviour only when $type is null.
     */
    private function resolveUser(int $id, ?string $type = null): array
{
    // Enforce explicit type to avoid ID collision
    if ($type === 'admin') {
        $admin = Admin::find($id);
        return [
            'model'    => $admin,
            'type'     => 'admin',
            'storedId' => $admin ? $this->adminStoredId($id) : null,
        ];
    }

    if ($type === 'employee') {
        $employee = Employee::find($id);
        return [
            'model'    => $employee,
            'type'     => 'employee',
            'storedId' => $employee ? $id : null,
        ];
    }

    // If type is missing or invalid, return nulls
    return ['model' => null, 'type' => null, 'storedId' => null];
}

    // =========================================================================
    // INDEX
    // =========================================================================

    public function index()
    {
        $admins      = Admin::with('department')->orderBy('full_name')->get();
        $employees   = Employee::with('department')->orderBy('full_name')->get();
        $departments = Department::orderBy('name')->get();
        $positions   = Position::where('status', 'active')->orderBy('name')->get();

        return view('admin.users.index', compact('admins', 'employees', 'departments', 'positions'));
    }

    // =========================================================================
    // SHOW  — accepts ?type=admin|employee to prevent ID collision
    // =========================================================================

    public function show(Request $request, int $user)
{
    $type = $request->query('type');
    if (!$type || !in_array($type, ['admin', 'employee'])) {
        return response()->json(['message' => 'User type required.'], 400);
    }
    $resolved = $this->resolveUser($user, $type);

    if (! $resolved['model']) {
        return response()->json(['message' => 'User not found.'], 404);
    }

    $model = $resolved['model'];

    return response()->json(array_merge($model->toArray(), [
        'type'       => $resolved['type'],
        'department' => $model->department ?? null,
    ]));
}

public function edit(Request $request, int $user)
{
    $type = $request->query('type');
    if (!$type || !in_array($type, ['admin', 'employee'])) {
        return response()->json(['message' => 'User type required.'], 400);
    }
    $resolved = $this->resolveUser($user, $type);

    if (! $resolved['model']) {
        return response()->json(['message' => 'User not found.'], 404);
    }

    return response()->json(array_merge(
        $resolved['model']->toArray(),
        ['type' => $resolved['type']]
    ));
}

    // =========================================================================
    // CREATE / STORE
    // =========================================================================

    public function create()
    {
        $departments = Department::orderBy('name')->get();
        $positions   = Position::where('status', 'active')->orderBy('name')->get();
        return view('admin.users.create', compact('departments', 'positions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type'          => ['required', 'in:admin,employee'],
            'full_name'     => ['required', 'string', 'max:255'],
            'username'      => ['required', 'string', 'max:255'],
            'email'         => ['nullable', 'email', 'max:255'],
            'phone_number'  => ['nullable', 'string', 'max:20'],
            'gender'        => ['nullable', 'in:Male,Female,Other'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position'      => ['nullable', 'string', 'max:255'],
            'status'        => ['nullable', 'in:active,inactive'],
            'password'      => ['required', 'string', 'min:8', 'confirmed'],
            'employment_status' => ['nullable', 'string', 'max:100'],
            'salary_grade'      => ['nullable', 'string', 'max:100'],
            'contract_date'     => ['nullable', 'date'],
            'tshirt_size'       => ['nullable', 'string', 'max:10'],
            'allergy'           => ['nullable', 'string', 'max:255'],
        ]);

        $type = $validated['type'];
        unset($validated['type'], $validated['password_confirmation']);
        $validated['password'] = Hash::make($request->password);
        $validated['status']   = $validated['status'] ?? 'active';

        if ($type === 'admin') {
            foreach (['employment_status','salary_grade','contract_date','tshirt_size','allergy'] as $f) {
                unset($validated[$f]);
            }
            Admin::create($validated);
        } else {
            Employee::create($validated);
        }

        if ($request->expectsJson()) {
            return response()->json(['message' => 'User created successfully.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'User created successfully.');
    }

    // =========================================================================
    // UPDATE  — reads 'type' from request body (hidden field in form)
    // =========================================================================

    public function update(Request $request, int $user)
    {
        $type     = $request->input('user_type') ?? $request->query('type');
        $resolved = $this->resolveUser($user, $type);

        if (! $resolved['model']) {
            if ($request->expectsJson()) return response()->json(['message' => 'User not found.'], 404);
            return redirect()->route('admin.users.index')->withErrors(['error' => 'User not found.']);
        }

        $model     = $resolved['model'];
        $isEmployee = $resolved['type'] === 'employee';
        $table      = $isEmployee ? 'employees' : 'admins';

        $rules = [
            'full_name'     => ['required', 'string', 'max:255'],
            'email'         => ['nullable', 'email', 'max:255', "unique:{$table},email,{$user}"],
            'phone_number'  => ['nullable', 'string', 'max:20'],
            'gender'        => ['nullable', 'in:Male,Female,Other'],
            'department_id' => ['nullable', 'exists:departments,id'],
            'position'      => ['nullable', 'string', 'max:255'],
            'status'        => ['nullable', 'in:active,inactive'],
            'password'      => ['nullable', 'string', 'min:8', 'confirmed'],
        ];

        if ($isEmployee) {
            $rules['employment_status'] = ['nullable', 'string', 'max:100'];
            $rules['salary_grade']      = ['nullable', 'string', 'max:100'];
            $rules['contract_date']     = ['nullable', 'date'];
            $rules['tshirt_size']       = ['nullable', 'string', 'max:10'];
            $rules['allergy']           = ['nullable', 'string', 'max:255'];
        }

        $request->validate($rules);

        $fields = ['full_name','email','phone_number','gender','department_id','position','status'];
        if ($isEmployee) {
            $fields = array_merge($fields, ['employment_status','salary_grade','contract_date','tshirt_size','allergy']);
        }

        foreach ($fields as $field) {
            if ($request->has($field)) {
                $model->$field = $request->$field;
            }
        }

        if ($request->filled('password')) {
            $model->password = Hash::make($request->password);
        }

        $model->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'User updated successfully.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'User updated successfully.');
    }

    // =========================================================================
    // DESTROY  — reads 'type' from request
    // =========================================================================

    public function destroy(Request $request, int $user)
    {
        $type     = $request->input('user_type') ?? $request->query('type');
        $resolved = $this->resolveUser($user, $type);

        if (! $resolved['model']) {
            if ($request->expectsJson()) return response()->json(['message' => 'User not found.'], 404);
            return redirect()->route('admin.users.index')->withErrors(['error' => 'User not found.']);
        }

        $storedId = $resolved['storedId'];
        $docs = EmployeeDocument::where('employee_id', $storedId)->get();
        foreach ($docs as $doc) {
            Storage::disk('local')->delete($doc->file_path);
            $doc->delete();
        }

        $resolved['model']->delete();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'User deleted successfully.']);
        }

        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    // =========================================================================
    // TOGGLE STATUS  — reads 'type' from request
    // =========================================================================

    public function toggleStatus(Request $request, int $user)
    {
        $request->validate(['status' => ['required', 'in:active,inactive']]);

        $type     = $request->input('user_type') ?? $request->query('type');
        $resolved = $this->resolveUser($user, $type);

        if (! $resolved['model']) {
            return redirect()->route('admin.users.index')->withErrors(['error' => 'User not found.']);
        }

        $resolved['model']->status = $request->status;
        $resolved['model']->save();

        return redirect()->route('admin.users.index')
            ->with('success', 'User status updated successfully.');
    }

    // =========================================================================
    // GET USER FILES  — accepts ?type=admin|employee
    // =========================================================================

    public function getUserFiles(Request $request, int $user)
    {
        $type     = $request->query('type');
        $resolved = $this->resolveUser($user, $type);

        if (! $resolved['model']) {
            return response()->json(['message' => 'User not found.'], 404);
        }

        $storedId    = $resolved['storedId'];
        $allowedKeys = EmployeeDocument::allowedKeys();

        $documents = EmployeeDocument::where('employee_id', $storedId)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('document_type');

        $uploadedCount = $documents->sum(fn($g) => $g->count());

        $canManageElc = $this->canManageElc();

        $result = collect($allowedKeys)->map(function (string $key) use ($documents, $user, $type, $canManageElc) {
            $files = $documents->get($key, collect());
            return [
                'key'      => $key,
                'uploaded' => $files->isNotEmpty(),
                'count'    => $files->count(),
                'files'    => $files->map(fn($doc) => [
                    'id'           => $doc->id,
                    'name'         => $doc->original_name,
                    'size'         => $doc->size,
                    'mime'         => $doc->mime_type,
                    'created_at'   => $doc->created_at?->format('M d, Y h:i A'),
                    'preview_url'    => route('admin.users.files.preview',    ['user' => $user, 'type' => $key]) . '?userType=' . ($type ?? 'employee') . '&docId=' . $doc->id,
                    'download_url'   => route('admin.users.files.download',   ['user' => $user, 'type' => $key]) . '?userType=' . ($type ?? 'employee') . '&docId=' . $doc->id,
                    'collabora_url'  => route('admin.users.files.collabora',  ['user' => $user, 'type' => $key]) . '?userType=' . ($type ?? 'employee') . '&docId=' . $doc->id,
                    'can_edit'       => $key === 'ELC' && $canManageElc,
                    'edit_url'       => $key === 'ELC' && $canManageElc
                        ? route('admin.users.files.edit', ['user' => $user, 'type' => $key]) . '?userType=' . ($type ?? 'employee') . '&docId=' . $doc->id
                        : null,
                ])->values(),
            ];
        })->values();

        $serviceRecordFiles = $resolved['model']->serviceRecords()
            ->where('status', 'active')
            ->with(['files' => fn($query) => $query->orderByDesc('created_at')])
            ->orderByDesc('created_at')
            ->get()
            ->flatMap(fn($record) => $record->files)
            ->values();

        $result->push([
            'key'      => 'Service Records',
            'uploaded' => $serviceRecordFiles->isNotEmpty(),
            'count'    => $serviceRecordFiles->count(),
            'files'    => $serviceRecordFiles->map(fn(ServiceRecordFile $file) => [
                'id'            => $file->id,
                'name'          => $file->original_name,
                'size'          => $file->size,
                'mime'          => $file->mime_type,
                'created_at'    => $file->created_at?->format('M d, Y h:i A'),
                'preview_url'   => route('admin.users.service-records.files.preview',  ['user' => $user, 'file' => $file->id]) . '?userType=' . ($type ?? 'employee'),
                'download_url'  => route('admin.users.service-records.files.download', ['user' => $user, 'file' => $file->id]) . '?userType=' . ($type ?? 'employee'),
                'collabora_url' => route('admin.users.service-records.files.collabora', ['user' => $user, 'file' => $file->id]) . '?userType=' . ($type ?? 'employee'),
            ])->values(),
        ]);

        $serviceRecordsUploaded = $serviceRecordFiles->isNotEmpty() ? 1 : 0;
        $totalSlots = count($allowedKeys) + 1;
        $uploadedSlots = $documents->keys()->count() + $serviceRecordsUploaded;

        return response()->json([
            'user_type' => $resolved['type'],
            'documents' => $result,
            'total'     => $totalSlots,
            'uploaded'  => $uploadedSlots,
            'missing'   => $totalSlots - $uploadedSlots,
        ]);
    }

    // =========================================================================
    // COLLABORA USER FILE
    // =========================================================================

    public function collaboraUserFile(Request $request, int $user, string $type)
    {
        $userType = $request->query('userType');
        $docId    = $request->query('docId');
        $resolved = $this->resolveUser($user, $userType);

        if (! $resolved['model']) abort(404, 'User not found.');

        $query = \App\Models\EmployeeDocument::where('employee_id', $resolved['storedId'])
            ->where('document_type', strtoupper($type));
        $doc = $docId ? $query->where('id', $docId)->firstOrFail() : $query->firstOrFail();

        if (! Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found.');

        $token = \App\Http\Controllers\WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $resolved['storedId'],
            'documentType' => strtoupper($type),
            'filePath'     => $doc->file_path,
            'originalName' => $doc->original_name,
        ]);

        $publicBase    = rtrim($request->getSchemeAndHttpHost() ?: config('app.url'), '/');
        $wopiBase      = rtrim(config('app.wopi_base_url') ?: $publicBase, '/');
        $collaboraBase = rtrim(config('app.collabora_url') ?: $publicBase, '/');
        $wopiSrc       = $wopiBase . route('wopi.files.info', ['token' => $token], false);
        $collaboraUrl  = $collaboraBase
            . '/browser/dist/cool.html?WOPISrc=' . urlencode($wopiSrc)
            . '&permission=readonly&closebutton=1&revisionhistory=0';

        return view('collabora.viewer', [
            'collaboraUrl' => $collaboraUrl,
            'fileName'     => $doc->original_name,
            'readOnly'     => true,
        ]);
    }

    // =========================================================================
    // PREVIEW USER FILE
    // =========================================================================

    public function previewUserFile(Request $request, int $user, string $type)
    {
        $userType = $request->query('userType');
        $docId    = $request->query('docId');
        $resolved = $this->resolveUser($user, $userType);

        if (! $resolved['model']) abort(404, 'User not found.');

        $query = EmployeeDocument::where('employee_id', $resolved['storedId'])
            ->where('document_type', strtoupper($type));
        $doc = $docId ? $query->where('id', $docId)->firstOrFail() : $query->firstOrFail();

        if (! Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found on disk.');

        $mime = $doc->mime_type ?: 'application/octet-stream';

        $officeTypes = [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-excel',
            'application/msword',
            'application/vnd.ms-powerpoint',
        ];

        if (in_array($mime, $officeTypes)) {
            return $this->collaboraUserFile($request, $user, $type);
        }

        return response(Storage::disk('local')->get($doc->file_path), 200)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . rawurlencode($doc->original_name) . '"')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Cache-Control', 'no-store');
    }

    // =========================================================================
    // DOWNLOAD USER FILE
    // =========================================================================

    public function downloadUserFile(Request $request, int $user, string $type)
    {
        $userType = $request->query('userType');
        $resolved = $this->resolveUser($user, $userType);

        if (! $resolved['model']) {
            abort(404, 'User not found.');
        }

        $docId = $request->query('docId');
        $query = EmployeeDocument::where('employee_id', $resolved['storedId'])
            ->where('document_type', strtoupper($type));
        $doc = $docId ? $query->where('id', $docId)->firstOrFail() : $query->firstOrFail();

        if (! Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on disk.');
        }

        return Storage::disk('local')->download($doc->file_path, $doc->original_name);
    }

    public function editUserFile(Request $request, int $user, string $type)
    {
        $key = strtoupper($type);

        if ($key !== 'ELC' || ! $this->canManageElc()) {
            abort(403, 'Only the assigned ELC manager can edit ELC documents.');
        }

        $userType = $request->query('userType');
        $docId    = $request->query('docId');
        $resolved = $this->resolveUser($user, $userType);

        if (! $resolved['model']) abort(404, 'User not found.');

        $query = EmployeeDocument::where('employee_id', $resolved['storedId'])
            ->where('document_type', $key);
        $doc = $docId ? $query->where('id', $docId)->firstOrFail() : $query->firstOrFail();

        if (! Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found.');

        $token = \App\Http\Controllers\WopiController::createToken([
            'type'          => 'employee-document',
            'readOnly'      => false,
            'canEditElc'    => true,
            'documentId'    => $doc->id,
            'employeeId'    => $resolved['storedId'],
            'documentType'  => $key,
            'filePath'      => $doc->file_path,
            'originalName'  => $doc->original_name,
        ]);

        return view('collabora.editor', [
            'collaboraUrl'  => $this->buildCollaboraUrlForMode($request, $token, false),
            'fileName'      => $doc->original_name,
            'fileExtension' => pathinfo($doc->original_name, PATHINFO_EXTENSION),
            'saveUrl'       => route('collabora.save'),
            'readOnly'      => false,
            'filePath'      => $doc->file_path,
        ]);
    }

    // =========================================================================
    // SERVICE RECORD FILES FOR VIEWED USER
    // =========================================================================

    public function downloadUserServiceRecordFile(Request $request, int $user, int $file)
    {
        $resolvedFile = $this->resolveServiceRecordFileForViewedUser($request, $user, $file);

        if (! Storage::disk('local')->exists($resolvedFile->file_path)) {
            abort(404, 'File not found on disk.');
        }

        return Storage::disk('local')->download($resolvedFile->file_path, $resolvedFile->original_name);
    }

    public function previewUserServiceRecordFile(Request $request, int $user, int $file)
    {
        $resolvedFile = $this->resolveServiceRecordFileForViewedUser($request, $user, $file);

        if (! Storage::disk('local')->exists($resolvedFile->file_path)) {
            abort(404, 'File not found on disk.');
        }

        $mime = $resolvedFile->mime_type ?: 'application/octet-stream';
        $officeTypes = [
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            'application/vnd.openxmlformats-officedocument.presentationml.presentation',
            'application/vnd.ms-excel',
            'application/msword',
            'application/vnd.ms-powerpoint',
        ];

        if (in_array($mime, $officeTypes, true)) {
            return $this->collaboraUserServiceRecordFile($request, $user, $file);
        }

        return response(Storage::disk('local')->get($resolvedFile->file_path), 200)
            ->header('Content-Type', $mime)
            ->header('Content-Disposition', 'inline; filename="' . rawurlencode($resolvedFile->original_name) . '"')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Cache-Control', 'no-store');
    }

    public function collaboraUserServiceRecordFile(Request $request, int $user, int $file)
    {
        $resolved = $this->resolveUser($user, $request->query('userType'));
        $resolvedFile = $this->resolveServiceRecordFileForViewedUser($request, $user, $file);

        if (! Storage::disk('local')->exists($resolvedFile->file_path)) {
            abort(404, 'File not found on disk.');
        }

        $token = \App\Http\Controllers\WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $resolved['storedId'],
            'documentType' => 'SERVICE_RECORD',
            'filePath'     => $resolvedFile->file_path,
            'originalName' => $resolvedFile->original_name,
        ]);

        return view('collabora.viewer', [
            'collaboraUrl' => $this->buildCollaboraUrl($request, $token),
            'fileName'     => $resolvedFile->original_name,
            'readOnly'     => true,
        ]);
    }

    private function resolveServiceRecordFileForViewedUser(Request $request, int $user, int $file): ServiceRecordFile
    {
        $resolved = $this->resolveUser($user, $request->query('userType'));

        if (! $resolved['model']) {
            abort(404, 'User not found.');
        }

        return ServiceRecordFile::whereHas('serviceRecord', function ($query) use ($resolved) {
            $query->where('recordable_type', get_class($resolved['model']))
                  ->where('recordable_id', $resolved['model']->id);
        })->findOrFail($file);
    }

    private function buildCollaboraUrl(Request $request, string $token): string
    {
        return $this->buildCollaboraUrlForMode($request, $token, true);
    }

    private function buildCollaboraUrlForMode(Request $request, string $token, bool $readOnly): string
    {
        $publicBase    = rtrim($request->getSchemeAndHttpHost() ?: config('app.url'), '/');
        $wopiBase      = rtrim(config('app.wopi_base_url') ?: $publicBase, '/');
        $collaboraBase = rtrim(config('app.collabora_url') ?: $publicBase, '/');
        $wopiSrc       = $wopiBase . route('wopi.files.info', ['token' => $token], false);
        $permission    = $readOnly ? 'readonly' : 'edit';

        return $collaboraBase
            . '/browser/dist/cool.html?WOPISrc=' . urlencode($wopiSrc)
            . '&permission=' . $permission . '&closebutton=1&revisionhistory=0&inhibitChangesMade=1';
    }
}
