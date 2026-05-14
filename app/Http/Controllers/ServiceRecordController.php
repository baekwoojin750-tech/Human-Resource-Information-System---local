<?php

namespace App\Http\Controllers;

use App\Models\ServiceRecord;
use App\Models\ServiceRecordFile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\WopiController;
use Illuminate\Support\Facades\Storage;

class ServiceRecordController extends Controller
{
    // =========================================================================
    // FETCH SERVICE RECORDS FOR USER (admin or employee)
    // =========================================================================

    public function getUserServiceRecords(Request $request)
    {
        $user = $this->resolveAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $records = $user->serviceRecords()
            ->where('status', 'active')
            ->orderByDesc('created_at')
            ->with('files')                    // â† eager-load to avoid N+1 and ensure file_count/total_size accessors use the cached relation
            ->get()
            ->map(fn(ServiceRecord $record) => [
                'id'          => $record->id,
                'title'       => $record->title,
                'description' => $record->description,
                'date_issued' => $record->date_issued?->format('M d, Y') ?? '',
                'status'      => $record->status,
                'file_count'  => $record->file_count,
                'total_size'  => $record->formatted_total_size,
                'created_at'  => $record->created_at->format('M d, Y h:i A'),
                'files'       => $record->files->map(fn(ServiceRecordFile $file) => [
                    'id'             => $file->id,
                    'original_name'  => $file->original_name,
                    'size'           => $file->size,
                    'formatted_size' => $file->formatted_size,
                    'mime_type'      => $file->mime_type,
                    'file_type'      => $file->file_type,
                    'created_at'     => $file->created_at->format('M d, Y'),
                    'download_url'   => $this->srmFileRoute('download', $file->id),
                    'view_url'       => $this->srmFileRoute('view',     $file->id),
                ])->toArray(),
            ])
            ->toArray();

        return response()->json([
            'records'       => $records,
            'total_records' => count($records),
            'total_files'   => collect($records)->sum('file_count'),
        ]);
    }

    // =========================================================================
    // CREATE SERVICE RECORD
    // =========================================================================

    public function store(Request $request)
    {
        $user = $this->resolveAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'date_issued' => ['nullable', 'date'],
        ]);

        $record = $user->serviceRecords()->create([
            'title'       => $request->title,
            'description' => $request->description,
            'date_issued' => $request->date_issued,
            'status'      => 'active',
        ]);

        return response()->json([
            'message' => 'Service record created successfully.',
            'record'  => $record,
            'id'      => $record->id,
        ]);
    }

    // =========================================================================
    // UPLOAD FILE TO SERVICE RECORD
    // =========================================================================

    public function uploadFile(Request $request, int $recordId)
    {
        try {
            $user = $this->resolveAuthenticatedUser();

            if (!$user) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            $request->validate([
                'file'      => ['required', 'file', 'max:102400'],
                'file_type' => ['nullable', 'string', 'max:50'],
            ]);

            // Verify the record belongs to this user
            $record = $user->serviceRecords()->findOrFail($recordId);

            $uploaded = $request->file('file');
            $userType = $user instanceof \App\Models\Admin ? 'admin' : 'employee';
            $path = $uploaded->store("files/service-records/{$userType}/{$user->id}/{$recordId}", 'local');

            if (!$path) {
                throw new \RuntimeException('File could not be stored on disk.');
            }

            $file = $record->files()->create([
                'file_path'     => $path,
                'original_name' => $uploaded->getClientOriginalName(),
                'mime_type'     => $uploaded->getMimeType(),
                'size'          => $uploaded->getSize(),
                'file_type'     => $request->file_type ?? 'document',
            ]);

            return response()->json([
                'message' => 'File uploaded successfully.',
                'file'    => [
                    'id'             => $file->id,
                    'original_name'  => $file->original_name,
                    'size'           => $file->size,
                    'formatted_size' => $file->formatted_size,
                    'mime_type'      => $file->mime_type,
                    'created_at'     => $file->created_at->format('M d, Y'),
                    'download_url'   => $this->srmFileRoute('download', $file->id),
                    'view_url'       => $this->srmFileRoute('view',     $file->id),
                ],
            ]);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json(['message' => implode(' ', \Illuminate\Support\Arr::flatten($e->errors()))], 422);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('ServiceRecord uploadFile exception: ' . $e->getMessage());
            return response()->json(['message' => 'Upload failed: ' . $e->getMessage()], 500);
        }
    }

    // =========================================================================
    // GET FILES FOR A SPECIFIC RECORD (used by the upload modal right panel)
    // =========================================================================

    public function getRecordFiles(int $recordId)
    {
        $user = $this->resolveAuthenticatedUser();
        if (!$user) return response()->json(['message' => 'Unauthenticated.'], 401);

        $record = $user->serviceRecords()->with('files')->findOrFail($recordId);

        $files = $record->files->map(fn(ServiceRecordFile $file) => [
            'id'             => $file->id,
            'original_name'  => $file->original_name,
            'size'           => $file->size,
            'formatted_size' => $file->formatted_size,
            'mime_type'      => $file->mime_type,
            'file_type'      => $file->file_type,
            'created_at'     => $file->created_at->format('M d, Y'),
            'download_url'   => $this->srmFileRoute('download', $file->id),
            'view_url'       => $this->srmFileRoute('view',     $file->id),
        ]);

        return response()->json(['files' => $files]);
    }

    // =========================================================================
    // DOWNLOAD FILE
    // =========================================================================

    public function downloadFile(int $fileId)
    {
        $user = $this->resolveAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $file = $this->resolveFileForUser($fileId, $user);

        if (!Storage::disk('local')->exists($file->file_path)) {
            abort(404, 'File not found on disk.');
        }

        return Storage::disk('local')->download($file->file_path, $file->original_name);
    }

    // =========================================================================
    // VIEW / STREAM FILE INLINE
    // =========================================================================

    public function viewFile(int $fileId)
    {
        $user = $this->resolveAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $file = $this->resolveFileForUser($fileId, $user);

        if (!Storage::disk('local')->exists($file->file_path)) {
            abort(404, 'File not found on disk.');
        }

        $isAdmin  = $user instanceof \App\Models\Admin;
        $storedId = $isAdmin ? (900000 + $user->id) : $user->id;

        $token = WopiController::createToken([
            'type'         => 'employee-document',
            'readOnly'     => true,
            'employeeId'   => $storedId,
            'documentType' => 'SERVICE_RECORD',
            'filePath'     => $file->file_path,
            'originalName' => $file->original_name,
        ]);

        return redirect($this->buildCollaboraUrl($token, $file->original_name));
    }

    // =========================================================================
    // DELETE FILE FROM RECORD
    // =========================================================================

    public function deleteFile(int $fileId)
    {
        $user = $this->resolveAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $file = $this->resolveFileForUser($fileId, $user);

        if (Storage::disk('local')->exists($file->file_path)) {
            Storage::disk('local')->delete($file->file_path);
        }
        $record = $file->serviceRecord;
        $file->delete();

        // Auto-delete the parent record if it has no files left
        if ($record->files()->count() === 0) {
            $record->delete();
        }

        return response()->json(['message' => 'File deleted successfully.']);
    }

    // =========================================================================
    // DELETE SERVICE RECORD (and all its files)
    // =========================================================================

    public function delete(int $recordId)
    {
        $user = $this->resolveAuthenticatedUser();

        if (!$user) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        $record = $user->serviceRecords()->findOrFail($recordId);

        foreach ($record->files as $file) {
            if (Storage::disk('local')->exists($file->file_path)) {
                Storage::disk('local')->delete($file->file_path);
            }
        }

        $record->delete();

        return response()->json(['message' => 'Service record deleted successfully.']);
    }

    // =========================================================================
    // HELPERS
    // =========================================================================

    /**
     * Resolve the authenticated user from either the admin or employee guard.
     */
    private function resolveAuthenticatedUser()
    {
        if (Auth::guard('admin')->check()) {
            return Auth::guard('admin')->user();
        }

        if (Auth::guard('employee')->check()) {
            return Auth::guard('employee')->user();
        }

        return null;
    }

    /**
     * Find a ServiceRecordFile that belongs to the given user, or abort 404.
     * Works for both admin and employee via the polymorphic recordable relationship.
     */
    private function resolveFileForUser(int $fileId, $user): ServiceRecordFile
    {
        return ServiceRecordFile::whereHas('serviceRecord', function ($query) use ($user) {
            $query->where('recordable_type', get_class($user))
                  ->where('recordable_id', $user->id);
        })->findOrFail($fileId);
    }

    /**
     * Build the correct named route for a service-record file action,
     * using the currently authenticated guard's prefix (admin. or employee.).
     *
     * Route names follow the pattern:
     *   admin.service-records.files.download
     *   admin.service-records.files.view
     *   employee.service-records.files.download
     *   employee.service-records.files.view
     */
    /**
     * Build the Collabora viewer URL from a WOPI token.
     * Mirrors ProfileController::buildCollaboraUrl exactly.
     */
    private function buildCollaboraUrl(string $token, string $fileName): string
    {
        $publicBase    = rtrim(request()->getSchemeAndHttpHost() ?: config('app.url'), '/');
        $wopiBase      = rtrim(config('app.wopi_base_url') ?: $publicBase, '/');
        $collaboraBase = rtrim(config('app.collabora_url') ?: $publicBase, '/');

        $wopiSrc        = $wopiBase . route('wopi.files.info', ['token' => $token], false);
        $encodedWopiSrc = urlencode($wopiSrc);

        return $collaboraBase
            . '/browser/dist/cool.html?WOPISrc='
            . $encodedWopiSrc
            . '&permission=readonly&closebutton=1&revisionhistory=0&inhibitChangesMade=1';
    }

    private function srmFileRoute(string $action, int $fileId): string
    {
        $prefix = Auth::guard('admin')->check() ? 'admin.' : 'employee.';

        return route($prefix . 'service-records.files.' . $action, ['fileId' => $fileId]);
    }
}