<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;
use App\Models\LearningDevelopment;
use App\Models\UserTemplate;
use App\Models\ServiceRecord;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // =========================================================================
    // HELPERS
    // =========================================================================

    private function adminStoredId(int $adminId): int
    {
        return 900000 + $adminId;
    }

    private function profileRules(int $userId, string $table): array
    {
        return [
            'full_name'     => ['required', 'string', 'max:255'],
            'email'         => ['nullable', 'email', 'max:255', "unique:{$table},email,{$userId}"],
            'phone_number'  => ['nullable', 'string', 'max:20'],
            'gender'        => ['nullable', 'string', 'in:Male,Female,Other'],
            'status'        => ['nullable', 'string', 'in:active,inactive'],
            'password'      => ['nullable', 'string', 'min:8', 'confirmed'],
            'profile_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];
    }

    private function handleProfileImage(Request $request, ?string $existingPath): string
    {
        if ($existingPath) {
            Storage::disk('public')->delete($existingPath);
        }

        return $request->file('profile_image')->store('profile-images', 'public');
    }

    // =========================================================================
    // PROFILE DISPLAY
    // =========================================================================

    public function index()
    {
        if (Auth::guard('admin')->check()) {
            $admin    = Auth::guard('admin')->user();
            $storedId = $this->adminStoredId($admin->id);

            $ldRecords = LearningDevelopment::where('user_id', $admin->id)
                ->where('user_type', 'admin')
                ->orderByDesc('date_from')
                ->get();

            return view('profile', array_merge(
                [
                    'admin'        => $admin,
                    'employee'     => null,
                    'ldRecords'    => $ldRecords,
                    'ldStoreRoute' => 'admin.learning-development.store',
                ],
                $this->documentViewData($admin, $storedId)
            ));
        }

        if (Auth::guard('employee')->check()) {
            $employee = Auth::guard('employee')->user();

            $ldRecords = LearningDevelopment::where('user_id', $employee->id)
                ->where('user_type', 'employee')
                ->orderByDesc('date_from')
                ->get();

            return view('profile', array_merge(
                [
                    'admin'        => null,
                    'employee'     => $employee,
                    'ldRecords'    => $ldRecords,
                    'ldStoreRoute' => 'employee.learning-development.store',
                ],
                $this->documentViewData($employee, $employee->id)
            ));
        }

        return redirect()->route('login')
            ->withErrors(['username' => 'Please log in to access this page.']);
    }

    // =========================================================================
    // DOCUMENT VIEW DATA
    // =========================================================================

    private function documentViewData($user, int $storedId): array
    {
        $slotMeta = [
            'PDS'     => ['sub' => 'Personal Data Sheet',             'type' => 'xlsx', 'row' => 'rg'],
            'WES'     => ['sub' => 'Work Experience Sheet',           'type' => 'xlsx', 'row' => 'rg'],
            'SALN-1A' => ['sub' => 'SALN 1-A',                        'type' => 'docx', 'row' => 'ry'],
            'SALN-1B' => ['sub' => 'SALN 1-B',                        'type' => 'docx', 'row' => 'ry'],
            'SALN-1C' => ['sub' => 'SALN 1-C',                        'type' => 'docx', 'row' => 'ry'],
            'IPCR'    => ['sub' => 'PSA-IPCR',                        'type' => 'xlsx', 'row' => 'ry'],
            'LEAVE'   => ['sub' => 'Leave Application',               'type' => 'xlsx', 'row' => 'rg'],
            'ELC'     => ['sub' => 'Earned Leave Credit',             'type' => 'xlsx', 'row' => 'ry'],
            'SWORN'   => ['sub' => 'Sworn Declaration',               'type' => 'docx', 'row' => 'rp'],
            'LD'      => ['sub' => 'Learning and Development',        'type' => 'xlsx', 'row' => 'rg'],
            'ODP'     => ['sub' => 'Oath of Data Privacy',            'type' => 'pdf',  'row' => 'rp'],
            'FTS'     => ['sub' => 'Request for Flexi Time Schedule', 'type' => 'docx', 'row' => 'rc'],
            'ABF'     => ['sub' => 'Absence Notification Form',       'type' => 'xlsx', 'row' => 'rc'],
        ];

        $accentColor = [
            'PDS'     => '#3b82f6', 'WES'     => '#3b82f6',
            'SALN-1A' => '#f59e0b', 'SALN-1B' => '#f59e0b', 'SALN-1C' => '#f59e0b',
            'IPCR'    => '#f59e0b', 'LEAVE'   => '#3b82f6', 'ELC'     => '#f59e0b',
            'SWORN'   => '#ef4444', 'LD'      => '#3b82f6', 'ODP'     => '#ef4444',
            'FTS'     => '#f59e0b', 'ABF'     => '#f59e0b',
        ];

        $userType      = $user instanceof \App\Models\Admin ? 'admin' : 'employee';
        $userId        = $user->id;
        $isAdminUser   = $user instanceof \App\Models\Admin;
        $userTemplates = UserTemplate::forUser($userId, $userType)->get()->keyBy('template_key');

        foreach ($slotMeta as $key => &$slot) {
            $slot['download_url']    = url('/default_files/' . $key . '.' . $slot['type']);
            $slot['collaboraEditor'] = null;
            $slot['collaboraViewer'] = route('collabora.user-template.view', [
                'userId'   => $userId,
                'userType' => $userType,
                'key'      => $key,
            ]);

            if ($template = $userTemplates->get($key)) {
                $slot['download_url'] = route('collabora.user-template.download', [
                    'userId'   => $userId,
                    'userType' => $userType,
                    'key'      => $key,
                ]);
                $slot['collaboraEditor'] = route('collabora.user-template.editor', [
                    'userId'   => $userId,
                    'userType' => $userType,
                    'key'      => $key,
                ]);
                $slot['collaboraViewer'] = route('collabora.user-template.viewer', [
                    'userId'   => $userId,
                    'userType' => $userType,
                    'key'      => $key,
                ]);
            }
        }
        unset($slot);

        // ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ÃƒÂ¢Ã¢â‚¬ÂÃ¢â€šÂ¬ KEY FIX: use ->groupBy('document_type') and ->all() to preserve
        //             string keys ('PDS', 'WES', ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¦) through the map operation.
        $uploaded = EmployeeDocument::where('employee_id', $storedId)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->orderByDesc('created_at')
            ->get()
            ->groupBy('document_type');

        $uploadedKeys = $uploaded->keys();

        $existingDocs = $uploaded->map(fn($versions) =>
            $versions->map(fn(EmployeeDocument $doc) => [
                'name'         => $doc->original_name,
                'size'         => $doc->size,
                'mime'         => $doc->mime_type,
                'created_at'   => $doc->created_at?->format('M d, Y h:i A') ?? '',
                'id'           => $doc->id,
                'download_url' => $isAdminUser
                    ? route('admin.profile.document.download',    ['type' => $doc->document_type])
                    : route('employee.profile.document.download', ['type' => $doc->document_type]),
                'view_url'     => $isAdminUser
                    ? route('admin.profile.document.collabora-view',    ['type' => $doc->document_type])
                    : route('employee.profile.document.collabora-view', ['type' => $doc->document_type]),
            ])->values()->toArray()
        )->all();  // ÃƒÂ¢Ã¢â‚¬Â Ã‚Â all() preserves string keys; toArray() can drop them

        $allFiles = collect(EmployeeDocument::allowedKeys())
            ->map(fn(string $key) => array_merge(
                ['name' => $key, 'done' => $uploadedKeys->contains($key)],
                $slotMeta[$key]
            ))
            ->values()
            ->toArray();

        $dotColors = collect(EmployeeDocument::allowedKeys())
            ->mapWithKeys(fn(string $key) => [
                $key => $uploadedKeys->contains($key) ? '#22c55e' : '#cbd5e1',
            ])
            ->toArray();

        $totalDocs = count($allFiles) + 1; // +1 for Service Records
        $uploadedDocs = $uploadedKeys->count() + ($user->serviceRecords()->where('status', 'active')->exists() ? 1 : 0); // +1 if Service Records slot is filled
        $missingDocs  = $totalDocs - $uploadedDocs;

        // Fetch service records for the user
        $serviceRecords = $user->serviceRecords()
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(ServiceRecord $record) => [
                'id'           => $record->id,
                'title'        => $record->title,
                'description'  => $record->description,
                'date_issued'  => $record->date_issued?->format('M d, Y') ?? '',
                'file_count'   => $record->files()->count(),
                'total_size'   => $record->formatted_total_size,
                'created_at'   => $record->created_at->format('M d, Y'),
            ])
            ->toArray();

        return compact(
            'allFiles',
            'existingDocs',
            'dotColors',
            'accentColor',
            'slotMeta',
            'totalDocs',
            'uploadedDocs',
            'missingDocs',
            'serviceRecords',
        );
    }

    // =========================================================================
    // PROFILE UPDATE ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â ADMIN
    // =========================================================================

    public function updateAdmin(Request $request)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return redirect()->route('login');
        }

        $request->validate($this->profileRules($admin->id, 'admins'));

        if ($request->has('full_name'))    $admin->full_name    = $request->full_name;
        if ($request->has('email'))        $admin->email        = $request->email;
        if ($request->has('phone_number')) $admin->phone_number = $request->phone_number;
        if ($request->has('gender'))       $admin->gender       = $request->gender;
        if ($request->has('status'))       $admin->status       = $request->status;

        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }

        if ($request->hasFile('profile_image')) {
            $admin->profile_image = $this->handleProfileImage($request, $admin->profile_image);
        }

        $admin->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Profile updated successfully.']);
        }

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    // =========================================================================
    // PROFILE UPDATE ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â EMPLOYEE
    // =========================================================================

    public function updateEmployee(Request $request)
    {
        $employee = Auth::guard('employee')->user();

        if (!$employee) {
            return redirect()->route('login');
        }

        $request->validate($this->profileRules($employee->id, 'employees'));

        if ($request->has('full_name'))    $employee->full_name    = $request->full_name;
        if ($request->has('email'))        $employee->email        = $request->email;
        if ($request->has('phone_number')) $employee->phone_number = $request->phone_number;
        if ($request->has('gender'))       $employee->gender       = $request->gender;
        if ($request->has('status'))       $employee->status       = $request->status;

        if ($request->filled('password')) {
            $employee->password = Hash::make($request->password);
        }

        if ($request->hasFile('profile_image')) {
            $employee->profile_image = $this->handleProfileImage($request, $employee->profile_image);
        }

        $employee->save();

        if ($request->expectsJson()) {
            return response()->json(['message' => 'Profile updated successfully.']);
        }

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    // =========================================================================
    // DOCUMENT UPLOAD ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â EMPLOYEE
    // =========================================================================

    public function uploadDocument(Request $request)
    {
        try {
            $employee = Auth::guard('employee')->user();

            if (!$employee) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            $request->validate([
                'document'     => ['required', 'file', 'max:102400'],
                'document_key' => ['required', 'string'],
            ]);

            $key = strtoupper(trim($request->input('document_key')));

            if (!in_array($key, EmployeeDocument::allowedKeys(), true)) {
                return response()->json(['message' => "Invalid document key: {$key}"], 422);
            }

            if ($key === 'ELC') {
                return response()->json(['message' => 'ELC documents are view-only from the profile page.'], 403);
            }

            $uploaded = $request->file('document');
            $path     = $uploaded->store("files/employee/{$employee->id}", 'local');

            if (!$path) {
                throw new \RuntimeException('File could not be stored on disk.');
            }

            EmployeeDocument::create([
                'employee_id'   => $employee->id,
                'document_type' => $key,
                'file_path'     => $path,
                'original_name' => $uploaded->getClientOriginalName(),
                'mime_type'     => $uploaded->getMimeType(),
                'size'          => $uploaded->getSize(),
            ]);

            return response()->json([
                'message'      => 'Document uploaded successfully.',
                'download_url' => route('employee.profile.document.download',       ['type' => $key]),
                'view_url'     => route('employee.profile.document.collabora-view', ['type' => $key]),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => implode(' ', \Illuminate\Support\Arr::flatten($e->errors()))], 422);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('uploadDocument exception: ' . $e->getMessage());
            return response()->json(['message' => 'Upload failed: ' . $e->getMessage()], 500);
        }
    }

    // =========================================================================
    // DOCUMENT UPLOAD ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â ADMIN
    // =========================================================================

    public function uploadDocumentAdmin(Request $request)
    {
        try {
            $admin = Auth::guard('admin')->user();

            if (!$admin) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            $request->validate([
                'document'     => ['required', 'file', 'max:102400'],
                'document_key' => ['required', 'string'],
            ]);

            $key = strtoupper(trim($request->input('document_key')));

            if (!in_array($key, EmployeeDocument::allowedKeys(), true)) {
                return response()->json(['message' => "Invalid document key: {$key}"], 422);
            }

            if ($key === 'ELC') {
                return response()->json(['message' => 'ELC documents are view-only from the profile page.'], 403);
            }

            $uploaded = $request->file('document');
            $path     = $uploaded->store("files/admin/{$admin->id}", 'local');

            if (!$path) {
                throw new \RuntimeException('File could not be stored on disk.');
            }

            $storedId = $this->adminStoredId($admin->id);
            EmployeeDocument::create([
                'employee_id'   => $storedId,
                'document_type' => $key,
                'file_path'     => $path,
                'original_name' => $uploaded->getClientOriginalName(),
                'mime_type'     => $uploaded->getMimeType(),
                'size'          => $uploaded->getSize(),
            ]);

            return response()->json([
                'message'      => 'Document uploaded successfully.',
                'download_url' => route('admin.profile.document.download',       ['type' => $key]),
                'view_url'     => route('admin.profile.document.collabora-view', ['type' => $key]),
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => implode(' ', \Illuminate\Support\Arr::flatten($e->errors()))], 422);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('uploadDocumentAdmin exception: ' . $e->getMessage());
            return response()->json(['message' => 'Upload failed: ' . $e->getMessage()], 500);
        }
    }

    // =========================================================================
    // DOCUMENT VIEW VIA COLLABORA ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â EMPLOYEE
    // =========================================================================

    public function viewDocumentCollabora(string $type)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) abort(401);

        $doc = EmployeeDocument::where('employee_id', $employee->id)
            ->where('document_type', strtoupper($type))
            ->firstOrFail();

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on disk.');
        }

        $token = WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $employee->id,
            'documentType' => strtoupper($type),
            'filePath'     => $doc->file_path,
            'originalName' => $doc->original_name,
        ]);

        return view('collabora.viewer', [
            'collaboraUrl' => $this->buildCollaboraUrl($token, $doc->original_name, true),
            'fileName'     => $doc->original_name,
            'readOnly'     => true,
        ]);
    }

    // =========================================================================
    // DOCUMENT VIEW VIA COLLABORA ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â ADMIN
    // =========================================================================

    public function viewDocumentCollaboraAdmin(string $type)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) abort(401);

        $doc = EmployeeDocument::where('employee_id', $this->adminStoredId($admin->id))
            ->where('document_type', strtoupper($type))
            ->firstOrFail();

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on disk.');
        }

        $token = WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $this->adminStoredId($admin->id),
            'documentType' => strtoupper($type),
            'filePath'     => $doc->file_path,
            'originalName' => $doc->original_name,
        ]);

        return view('collabora.viewer', [
            'collaboraUrl' => $this->buildCollaboraUrl($token, $doc->original_name, true),
            'fileName'     => $doc->original_name,
            'readOnly'     => true,
        ]);
    }

    // =========================================================================
    // DOCUMENT DOWNLOAD ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â EMPLOYEE
    // =========================================================================

    public function downloadDocument(string $type)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) abort(401);

        $doc = EmployeeDocument::where('employee_id', $employee->id)
            ->where('document_type', strtoupper($type))
            ->firstOrFail();

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on disk.');
        }

        return Storage::disk('local')->download($doc->file_path, $doc->original_name);
    }

    // =========================================================================
    // DOCUMENT DOWNLOAD ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â ADMIN
    // =========================================================================

    public function downloadDocumentAdmin(string $type)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) abort(401);

        $doc = EmployeeDocument::where('employee_id', $this->adminStoredId($admin->id))
            ->where('document_type', strtoupper($type))
            ->firstOrFail();

        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on disk.');
        }

        return Storage::disk('local')->download($doc->file_path, $doc->original_name);
    }

    // =========================================================================
    // DOCUMENT VIEW (inline stream) ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â EMPLOYEE
    // =========================================================================

    public function viewDocument(string $type)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) abort(401);

        $doc = EmployeeDocument::where('employee_id', $employee->id)
            ->where('document_type', strtoupper($type))
            ->firstOrFail();

        return $this->serveInline($doc);
    }

    // =========================================================================
    // DOCUMENT VIEW (inline stream) ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â ADMIN
    // =========================================================================

    public function viewDocumentAdmin(string $type)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) abort(401);

        $doc = EmployeeDocument::where('employee_id', $this->adminStoredId($admin->id))
            ->where('document_type', strtoupper($type))
            ->firstOrFail();

        return $this->serveInline($doc);
    }

    private function serveInline(EmployeeDocument $doc): \Symfony\Component\HttpFoundation\Response
    {
        if (!Storage::disk('local')->exists($doc->file_path)) {
            abort(404, 'File not found on disk.');
        }

        $ext         = strtolower(pathinfo($doc->original_name, PATHINFO_EXTENSION));
        $officeTypes = ['xlsx', 'xls', 'doc', 'docx', 'ppt', 'pptx', 'odt', 'ods', 'odp'];

        if (in_array($ext, $officeTypes)) {
            return $this->serveAsPdf($doc->file_path, $doc->original_name);
        }

        $contents = Storage::disk('local')->get($doc->file_path);
        $mimeType = $doc->mime_type ?: 'application/octet-stream';

        return response($contents, 200)
            ->header('Content-Type', $mimeType)
            ->header('Content-Disposition', 'inline; filename="' . rawurlencode($doc->original_name) . '"')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }

// =========================================================================
// LIST UPLOADED FILES FOR A SLOT ÃƒÂ¢Ã¢â€šÂ¬Ã¢â‚¬Â ADMIN
// =========================================================================

    // =========================================================================
    // LIST UPLOADED FILES FOR A SLOT - ADMIN
    // =========================================================================

    public function getDocumentFilesAdmin(string $key)
    {
        $admin = Auth::guard('admin')->user();

        if (!$admin) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $key      = strtoupper(trim($key));
        $storedId = $this->adminStoredId($admin->id);

        if (!in_array($key, EmployeeDocument::allowedKeys(), true)) {
            return response()->json(['message' => "Invalid document key: {$key}"], 422);
        }

        $docs = EmployeeDocument::where('employee_id', $storedId)
            ->where('document_type', $key)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(EmployeeDocument $doc) => [
                'name'         => $doc->original_name,
                'size'         => $doc->size,
                'mime'         => $doc->mime_type,
                'created_at'   => $doc->created_at?->format('M d, Y h:i A') ?? '',
                'id'           => $doc->id,
                'download_url' => route('admin.profile.document.download',
                                    ['type' => $doc->document_type]),
                'view_url'     => route('admin.profile.document.collabora-view',
                                    ['type' => $doc->document_type]),
            ])
            ->values()
            ->toArray();

        return response()->json($docs);
    }

    // =========================================================================
    // LIST UPLOADED FILES FOR A SLOT - EMPLOYEE
    // =========================================================================

    public function getDocumentFiles(string $key)
    {
        $employee = Auth::guard('employee')->user();

        if (!$employee) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $key = strtoupper(trim($key));

        if (!in_array($key, EmployeeDocument::allowedKeys(), true)) {
            return response()->json(['message' => "Invalid document key: {$key}"], 422);
        }

        $docs = EmployeeDocument::where('employee_id', $employee->id)
            ->where('document_type', $key)
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->orderByDesc('created_at')
            ->get()
            ->map(fn(EmployeeDocument $doc) => [
                'name'         => $doc->original_name,
                'size'         => $doc->size,
                'mime'         => $doc->mime_type,
                'created_at'   => $doc->created_at?->format('M d, Y h:i A') ?? '',
                'id'           => $doc->id,
                'download_url' => route('employee.profile.document.download',
                                    ['type' => $doc->document_type]),
                'view_url'     => route('employee.profile.document.collabora-view',
                                    ['type' => $doc->document_type]),
            ])
            ->values()
            ->toArray();

        return response()->json($docs);
    }

    public function downloadDocumentById(int $id)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) abort(401);
        $doc = EmployeeDocument::where('id', $id)->where('employee_id', $employee->id)->firstOrFail();
        if (!Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found on disk.');
        return Storage::disk('local')->download($doc->file_path, $doc->original_name);
    }

    public function viewDocumentById(int $id)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) abort(401);
        $doc = EmployeeDocument::where('id', $id)->where('employee_id', $employee->id)->firstOrFail();
        if (!Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found on disk.');
        $token = WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $employee->id,
            'documentType' => $doc->document_type,
            'filePath'     => $doc->file_path,
            'originalName' => $doc->original_name,
        ]);
        return redirect($this->buildCollaboraUrl($token, $doc->original_name, true));
    }

    public function downloadDocumentByIdAdmin(int $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) abort(401);
        $doc = EmployeeDocument::where('id', $id)->where('employee_id', $this->adminStoredId($admin->id))->firstOrFail();
        if (!Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found on disk.');
        return Storage::disk('local')->download($doc->file_path, $doc->original_name);
    }

    public function viewDocumentByIdAdmin(int $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) abort(401);
        $doc = EmployeeDocument::where('id', $id)
                               ->where('employee_id', $this->adminStoredId($admin->id))
                               ->firstOrFail();
        if (!Storage::disk('local')->exists($doc->file_path)) abort(404, 'File not found on disk.');
        $token = WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $this->adminStoredId($admin->id),
            'documentType' => $doc->document_type,
            'filePath'     => $doc->file_path,
            'originalName' => $doc->original_name,
        ]);
        return redirect($this->buildCollaboraUrl($token, $doc->original_name, true));
    }

    private function serveAsPdf(string $filePath, string $originalName): \Symfony\Component\HttpFoundation\Response
    {
        $absolutePath = Storage::disk('local')->path($filePath);
        $outputDir    = sys_get_temp_dir();
        $baseName     = pathinfo($absolutePath, PATHINFO_FILENAME);
        $pdfPath      = $outputDir . DIRECTORY_SEPARATOR . $baseName . '.pdf';
        $pdfName      = pathinfo($originalName, PATHINFO_FILENAME) . '.pdf';

        if (file_exists($pdfPath)) unlink($pdfPath);

        $cmd = sprintf(
            'libreoffice --headless --convert-to pdf --outdir %s %s 2>&1',
            escapeshellarg($outputDir),
            escapeshellarg($absolutePath)
        );
        exec($cmd, $output, $exitCode);

        if ($exitCode === 0 && file_exists($pdfPath)) {
            $pdfContent = file_get_contents($pdfPath);
            unlink($pdfPath);
            return response($pdfContent, 200)
                ->header('Content-Type', 'application/pdf')
                ->header('Content-Disposition', 'inline; filename="' . rawurlencode($pdfName) . '"')
                ->header('X-Frame-Options', 'SAMEORIGIN')
                ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
        }

        // Fallback: serve original inline
        $contents = Storage::disk('local')->get($filePath);
        return response($contents, 200)
            ->header('Content-Type', 'application/octet-stream')
            ->header('Content-Disposition', 'inline; filename="' . rawurlencode($originalName) . '"')
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('Cache-Control', 'no-store, no-cache, must-revalidate');
    }


    private function buildCollaboraUrl(string $token, string $fileName, bool $readOnly): string
    {
        $publicBase    = rtrim(request()->getSchemeAndHttpHost() ?: config('app.url'), '/');
        $wopiBase      = rtrim(config('app.wopi_base_url') ?: $publicBase, '/');
        $collaboraBase = rtrim(config('app.collabora_url') ?: $publicBase, '/');

        $wopiSrc        = $wopiBase . route('wopi.files.info', ['token' => $token], false);
        $encodedWopiSrc = urlencode($wopiSrc);
        $permission     = $readOnly ? 'readonly' : 'edit';

        return $collaboraBase
            . '/browser/dist/cool.html?WOPISrc='
            . $encodedWopiSrc
            . '&permission='
            . $permission
            . '&closebutton=1&revisionhistory=0&inhibitChangesMade=1';
    }

    public function deleteDocumentById(int $id)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) return response()->json(['message' => 'Unauthenticated.'], 401);
        $doc = EmployeeDocument::where('id', $id)->where('employee_id', $employee->id)->first();
        if (!$doc) return response()->json(['message' => 'Document not found.'], 404);
        if ($doc->document_type === 'ELC') return response()->json(['message' => 'ELC documents are view-only from the profile page.'], 403);
        Storage::disk('local')->delete($doc->file_path);
        $doc->delete();
        return response()->json(['message' => 'Document deleted.', 'id' => $id]);
    }

    public function deleteDocumentByIdAdmin(int $id)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) return response()->json(['message' => 'Unauthenticated.'], 401);
        $doc = EmployeeDocument::where('id', $id)->where('employee_id', $this->adminStoredId($admin->id))->first();
        if (!$doc) return response()->json(['message' => 'Document not found.'], 404);
        if ($doc->document_type === 'ELC') return response()->json(['message' => 'ELC documents are view-only from the profile page.'], 403);
        Storage::disk('local')->delete($doc->file_path);
        $doc->delete();
        return response()->json(['message' => 'Document deleted.', 'id' => $id]);
    }
    // =========================================================================
    // DOCUMENT DELETE Ã¢â‚¬â€ EMPLOYEE
    // =========================================================================
    public function deleteDocument(string $type)
    {
        $employee = Auth::guard('employee')->user();
        if (!$employee) return response()->json(['message' => 'Unauthenticated.'], 401);
        $doc = EmployeeDocument::where('employee_id', $employee->id)
            ->where('document_type', strtoupper($type))
            ->firstOrFail();
        if ($doc->document_type === 'ELC') return response()->json(['message' => 'ELC documents are view-only from the profile page.'], 403);
        Storage::disk('local')->delete($doc->file_path);
        $doc->delete();
        return response()->json(['message' => 'Document deleted.', 'type' => $type]);
    }

    // =========================================================================
    // DOCUMENT DELETE Ã¢â‚¬â€ ADMIN
    // =========================================================================
    public function deleteDocumentAdmin(string $type)
    {
        $admin = Auth::guard('admin')->user();
        if (!$admin) return response()->json(['message' => 'Unauthenticated.'], 401);
        $doc = EmployeeDocument::where('employee_id', $this->adminStoredId($admin->id))
            ->where('document_type', strtoupper($type))
            ->firstOrFail();
        if ($doc->document_type === 'ELC') return response()->json(['message' => 'ELC documents are view-only from the profile page.'], 403);
        Storage::disk('local')->delete($doc->file_path);
        $doc->delete();
        return response()->json(['message' => 'Document deleted.', 'type' => $type]);
    }
}
