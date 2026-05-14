<?php

namespace App\Http\Controllers;

use App\Models\UserTemplate;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class WopiController extends Controller
{
    // ── Public WOPI endpoints ────────────────────────────────────────────────

    public function checkFileInfo(string $token, Request $request)
    {
        $payload = $this->resolvePayload($token);
        $meta    = $this->resolveFileMeta($payload);

        $canWrite = ($payload['type'] === 'employee-document')
            ? (($payload['documentType'] ?? null) === 'ELC' && ($payload['canEditElc'] ?? false) && ! ($payload['readOnly'] ?? true))
            : ! ($payload['readOnly'] ?? true);

        return response()->json([
            'BaseFileName'           => $meta['name'],
            'Size'                   => $meta['size'],
            'Version'                => $meta['version'],
            'LastModifiedTime'       => $meta['last_modified'] ?? now()->toIso8601String(),
            'OwnerId'                => (string) ($payload['userId'] ?? $payload['employeeId'] ?? 'system'),
            'UserId'                 => (string) ($payload['userId'] ?? $payload['employeeId'] ?? 'guest'),
            'UserFriendlyName'       => ucfirst($payload['userType'] ?? 'User') . ' ' . ($payload['userId'] ?? $payload['employeeId'] ?? ''),
            'UserCanWrite'           => $canWrite,
            'ReadOnly'               => ! $canWrite,
            'SupportsUpdate'         => $canWrite,
            'UserCanNotWriteRelative' => true,
            'SupportsRename'          => false,
            'UserCanRename'           => false,
            'SupportsLocks'          => $canWrite,
            'SupportsFolders'        => false,
            'SupportsCoauth'         => false,
            'DisablePrint'           => false,
            'DisableExport'          => false,
            'DisableCopy'            => false,
            'HideSaveOption'         => ! $canWrite,
            'HideExportOption'       => false,
            'HidePrintOption'        => false,
            'EnableOwnerTermination' => false,
        ]);
    }

    public function getFileContents(string $token, Request $request)
    {
        $payload = $this->resolvePayload($token);
        return $this->streamFile($payload);
    }

    public function handleFileOperation(string $token, Request $request)
    {
        $payload = $this->resolvePayload($token);
        $override = strtoupper((string) $request->header('X-WOPI-Override', ''));
        $lock = (string) $request->header('X-WOPI-Lock', '');
        $oldLock = (string) $request->header('X-WOPI-OldLock', '');
        $lockKey = $this->lockCacheKey($payload);
        $currentLock = (string) Cache::get($lockKey, '');

        return match ($override) {
            'LOCK' => $this->wopiLock($lockKey, $currentLock, $lock, $oldLock),
            'REFRESH_LOCK' => $this->wopiRefreshLock($lockKey, $currentLock, $lock),
            'UNLOCK' => $this->wopiUnlock($lockKey, $currentLock, $lock),
            'GET_LOCK' => response('', 200)->header('X-WOPI-Lock', $currentLock),
            default => response('', 200),
        };
    }

    public function putFileContents(string $token, Request $request)
    {
        $payload = $this->resolvePayload($token);
        $override = strtoupper((string) $request->header('X-WOPI-Override', 'PUT'));
        $lock = (string) $request->header('X-WOPI-Lock', '');
        $currentLock = (string) Cache::get($this->lockCacheKey($payload), '');

        if ($override !== 'PUT') {
            Log::info('WOPI non-PUT override ignored', [
                'override' => $override,
                'type' => $payload['type'] ?? null,
                'document_id' => $payload['documentId'] ?? null,
            ]);

            return response('', 200);
        }

        if ($payload['readOnly'] ?? true) {
            return response()->json(['status' => 'error', 'message' => 'Read-only document'], 403);
        }

        if ($currentLock !== '' && $lock !== '' && ! hash_equals($currentLock, $lock)) {
            return response('', 409)->header('X-WOPI-Lock', $currentLock);
        }

        $content = $request->getContent();
        if (empty($content)) {
            return response()->json(['status' => 'error', 'message' => 'Empty body'], 400);
        }

        try {
            $this->saveFile($payload, $content);
            $meta = $this->resolveFileMeta($payload);

            return response()->json([
                'LastModifiedTime' => now()->toIso8601String(),
                'LastModifiedTimeUserFriendly' => now()->format('M d, Y h:i A'),
            ])->header('X-WOPI-ItemVersion', $meta['version']);
        } catch (\Throwable $e) {
            Log::error('WOPI PutFile failed', [
                'token' => $token,
                'type' => $payload['type'] ?? null,
                'document_id' => $payload['documentId'] ?? null,
                'error' => $e->getMessage(),
            ]);
            return response()->json(['status' => 'error', 'message' => 'Save failed'], 500);
        }
    }

    // ── Token helpers ────────────────────────────────────────────────────────

    public static function createToken(array $payload): string
    {
        $token = (string) \Illuminate\Support\Str::uuid();
        Cache::put("wopi_token:{$token}", $payload, now()->addHours(2));
        return $token;
    }

    // ── Private helpers ──────────────────────────────────────────────────────

    private function resolvePayload(string $token): array
    {
        $payload = Cache::get("wopi_token:{$token}");
        abort_if(empty($payload), 401, 'Invalid or expired WOPI token.');
        return $payload;
    }

    private function resolveFileMeta(array $payload): array
    {
        switch ($payload['type']) {

            case 'user-template':
                $template = UserTemplate::forUserAndKey(
                    (int) $payload['userId'],
                    $payload['userType'],
                    $payload['key']
                )->firstOrFail();
                return [
                    'name'    => $template->original_name,
                    'size'    => (int) $template->size,
                    'version' => (string) $template->updated_at?->timestamp,
                    'last_modified' => $template->updated_at?->toIso8601String() ?? now()->toIso8601String(),
                ];

            case 'employee-document':
                $document = $this->resolveEmployeeDocument($payload);
                $filePath = $document->file_path;
                abort_unless(Storage::disk('local')->exists($filePath), 404, 'Employee document not found.');
                return [
                    'name'    => $document->original_name ?: ($payload['originalName'] ?? basename($filePath)),
                    'size'    => (int) ($document->size ?: Storage::disk('local')->size($filePath)),
                    'version' => $this->documentVersion($document),
                    'last_modified' => $document->updated_at?->toIso8601String() ?? now()->toIso8601String(),
                ];

            case 'file':
                $file = \App\Models\File::findOrFail($payload['fileId']);
                return [
                    'name'    => $file->name,
                    'size'    => (int) ($file->size ?? Storage::disk('local')->size($file->path)),
                    'version' => (string) ($file->updated_at?->timestamp ?? time()),
                    'last_modified' => $file->updated_at?->toIso8601String() ?? now()->toIso8601String(),
                ];

            case 'default':
                $path = public_path('default_files/' . $payload['fileName']);
                abort_unless(file_exists($path), 404, 'Default template not found.');
                return [
                    'name'    => $payload['fileName'],
                    'size'    => (int) filesize($path),
                    'version' => (string) filemtime($path),
                    'last_modified' => date('c', filemtime($path)),
                ];

            case 'file-path':
                $path = storage_path('app/' . $payload['filePath']);
                abort_unless(file_exists($path), 404, 'File not found.');
                return [
                    'name'    => basename($payload['filePath']),
                    'size'    => (int) filesize($path),
                    'version' => (string) filemtime($path),
                    'last_modified' => date('c', filemtime($path)),
                ];

            default:
                abort(400, 'Unknown WOPI token type.');
        }
    }

    private function streamFile(array $payload): StreamedResponse
    {
        switch ($payload['type']) {

            case 'user-template':
                $template = UserTemplate::forUserAndKey(
                    (int) $payload['userId'],
                    $payload['userType'],
                    $payload['key']
                )->firstOrFail();
                return Storage::disk('private')->response(
                    $template->file_path,
                    $template->original_name,
                    ['Content-Disposition' => 'inline']
                );

            case 'employee-document':
                $document     = $this->resolveEmployeeDocument($payload);
                $filePath     = $document->file_path;
                abort_unless(Storage::disk('local')->exists($filePath), 404, 'Employee document not found.');
                // Use Storage::disk('local')->path() to correctly resolve the absolute path
                $absolutePath = Storage::disk('local')->path($filePath);
                $fileName     = $document->original_name ?: ($payload['originalName'] ?? basename($filePath));
                $mime         = mime_content_type($absolutePath) ?: 'application/octet-stream';

                return response()->stream(function () use ($absolutePath) {
                    $stream = fopen($absolutePath, 'rb');
                    fpassthru($stream);
                    fclose($stream);
                }, 200, [
                    'Content-Type'        => $mime,
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                    'Content-Length'      => filesize($absolutePath),
                ]);

            case 'file':
                $file = \App\Models\File::findOrFail($payload['fileId']);
                return Storage::disk('local')->response(
                    $file->path,
                    $file->name,
                    ['Content-Disposition' => 'inline']
                );

            case 'default':
                $path     = public_path('default_files/' . $payload['fileName']);
                $fileName = $payload['fileName'];
                abort_unless(file_exists($path), 404, 'Default template not found.');

                return response()->stream(function () use ($path) {
                    $stream = fopen($path, 'rb');
                    fpassthru($stream);
                    fclose($stream);
                }, 200, [
                    'Content-Type'        => mime_content_type($path) ?: 'application/octet-stream',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                    'Content-Length'      => filesize($path),
                ]);

            case 'file-path':
                $path     = storage_path('app/' . $payload['filePath']);
                $fileName = basename($payload['filePath']);
                abort_unless(file_exists($path), 404, 'File not found.');

                return response()->stream(function () use ($path) {
                    $stream = fopen($path, 'rb');
                    fpassthru($stream);
                    fclose($stream);
                }, 200, [
                    'Content-Type'        => mime_content_type($path) ?: 'application/octet-stream',
                    'Content-Disposition' => 'inline; filename="' . $fileName . '"',
                    'Content-Length'      => filesize($path),
                ]);

            default:
                abort(400, 'Unknown WOPI token type.');
        }
    }

    private function saveFile(array $payload, string $content): void
    {
        switch ($payload['type']) {

            case 'user-template':
                $template = UserTemplate::forUserAndKey(
                    (int) $payload['userId'],
                    $payload['userType'],
                    $payload['key']
                )->firstOrFail();
                Storage::disk('private')->put($template->file_path, $content);
                $template->update([
                    'size'       => strlen($content),
                    'updated_at' => now(),
                ]);
                break;

            case 'employee-document':
                // Employee uploaded docs are read-only in viewer — should never reach here
                if (($payload['documentType'] ?? null) !== 'ELC' || ! ($payload['canEditElc'] ?? false)) {
                    abort(403, 'Employee documents are read-only.');
                }

                $document = $this->resolveEmployeeDocument($payload);

                if ($document->document_type !== 'ELC') {
                    abort(403, 'Only ELC documents can be edited here.');
                }

                Storage::disk('local')->put($document->file_path, $content);
                $document->update([
                    'size'       => strlen($content),
                    'updated_at' => now(),
                ]);

                Log::info('ELC document saved through WOPI', [
                    'document_id' => $document->id,
                    'employee_id' => $document->employee_id,
                    'file_path' => $document->file_path,
                    'bytes' => strlen($content),
                ]);
                break;

            case 'file':
                $file = \App\Models\File::findOrFail($payload['fileId']);
                Storage::disk('local')->put($file->path, $content);
                $file->update(['size' => strlen($content), 'updated_at' => now()]);
                break;

            case 'default':
                abort(403, 'Cannot overwrite a default template.');

            case 'file-path':
                $path = storage_path('app/' . $payload['filePath']);
                abort_unless(file_exists($path), 404, 'File not found.');
                file_put_contents($path, $content);
                break;
        }
    }

    private function resolveEmployeeDocument(array $payload): EmployeeDocument
    {
        if (! empty($payload['documentId'])) {
            return EmployeeDocument::where('id', $payload['documentId'])
                ->when(isset($payload['employeeId']), fn ($query) => $query->where('employee_id', $payload['employeeId']))
                ->firstOrFail();
        }

        return EmployeeDocument::where('file_path', $payload['filePath'] ?? null)->firstOrFail();
    }

    private function documentVersion(EmployeeDocument $document): string
    {
        $timestamp = $document->updated_at?->getTimestamp() ?? 0;

        return implode(':', [
            $document->id,
            $timestamp,
            (int) ($document->size ?? 0),
        ]);
    }

    private function lockCacheKey(array $payload): string
    {
        if (($payload['type'] ?? null) === 'employee-document' && ! empty($payload['documentId'])) {
            return 'wopi_lock:employee-document:' . $payload['documentId'];
        }

        return 'wopi_lock:' . md5(json_encode([
            $payload['type'] ?? 'unknown',
            $payload['fileId'] ?? null,
            $payload['filePath'] ?? null,
            $payload['userId'] ?? null,
            $payload['userType'] ?? null,
            $payload['key'] ?? null,
        ]));
    }

    private function wopiLock(string $lockKey, string $currentLock, string $requestedLock, string $oldLock = '')
    {
        if ($requestedLock === '') {
            return response('', 400);
        }

        if ($currentLock !== '' && $oldLock !== '' && hash_equals($currentLock, $oldLock)) {
            Cache::put($lockKey, $requestedLock, now()->addMinutes(30));

            return response('', 200);
        }

        if ($currentLock !== '' && ! hash_equals($currentLock, $requestedLock)) {
            return response('', 409)->header('X-WOPI-Lock', $currentLock);
        }

        Cache::put($lockKey, $requestedLock, now()->addMinutes(30));

        return response('', 200);
    }

    private function wopiRefreshLock(string $lockKey, string $currentLock, string $requestedLock)
    {
        if ($currentLock === '' || hash_equals($currentLock, $requestedLock)) {
            Cache::put($lockKey, $requestedLock, now()->addMinutes(30));

            return response('', 200);
        }

        return response('', 409)->header('X-WOPI-Lock', $currentLock);
    }

    private function wopiUnlock(string $lockKey, string $currentLock, string $requestedLock)
    {
        if ($currentLock === '' || hash_equals($currentLock, $requestedLock)) {
            Cache::forget($lockKey);

            return response('', 200);
        }

        return response('', 409)->header('X-WOPI-Lock', $currentLock);
    }
}
