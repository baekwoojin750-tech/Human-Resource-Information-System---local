<?php

namespace App\Http\Controllers;

use App\Models\UserTemplate;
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
    ? false
    : ! ($payload['readOnly'] ?? true);

        return response()->json([
            'BaseFileName'           => $meta['name'],
            'Size'                   => $meta['size'],
            'Version'                => $meta['version'],
            'OwnerId'                => (string) ($payload['userId'] ?? $payload['employeeId'] ?? 'system'),
            'UserId'                 => (string) ($payload['userId'] ?? $payload['employeeId'] ?? 'guest'),
            'UserFriendlyName'       => ucfirst($payload['userType'] ?? 'User') . ' ' . ($payload['userId'] ?? $payload['employeeId'] ?? ''),
            'UserCanWrite'           => $canWrite,
            'ReadOnly'               => ! $canWrite,
            'SupportsUpdate'         => $canWrite,
            'UserCanNotWriteRelative' => true,
            'SupportsRename'          => false,
            'UserCanRename'           => false,
            'SupportsLocks'          => false,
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

    public function putFileContents(string $token, Request $request)
    {
        $payload = $this->resolvePayload($token);

        if ($payload['readOnly'] ?? true) {
            return response()->json(['status' => 'error', 'message' => 'Read-only document'], 403);
        }

        $content = $request->getContent();
        if (empty($content)) {
            return response()->json(['status' => 'error', 'message' => 'Empty body'], 400);
        }

        try {
            $this->saveFile($payload, $content);
            return response()->json(['LastModifiedTime' => now()->toIso8601String()]);
        } catch (\Throwable $e) {
            Log::error('WOPI PutFile failed', ['token' => $token, 'error' => $e->getMessage()]);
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
                ];

            case 'employee-document':
                $filePath = $payload['filePath'];
                abort_unless(Storage::disk('local')->exists($filePath), 404, 'Employee document not found.');
                return [
                    'name'    => $payload['originalName'] ?? basename($filePath),
                    'size'    => (int) Storage::disk('local')->size($filePath),
                    'version' => (string) Storage::disk('local')->lastModified($filePath),
                ];

            case 'file':
                $file = \App\Models\File::findOrFail($payload['fileId']);
                return [
                    'name'    => $file->name,
                    'size'    => (int) ($file->size ?? Storage::disk('local')->size($file->path)),
                    'version' => (string) ($file->updated_at?->timestamp ?? time()),
                ];

            case 'default':
                $path = public_path('default_files/' . $payload['fileName']);
                abort_unless(file_exists($path), 404, 'Default template not found.');
                return [
                    'name'    => $payload['fileName'],
                    'size'    => (int) filesize($path),
                    'version' => (string) filemtime($path),
                ];

            case 'file-path':
                $path = storage_path('app/' . $payload['filePath']);
                abort_unless(file_exists($path), 404, 'File not found.');
                return [
                    'name'    => basename($payload['filePath']),
                    'size'    => (int) filesize($path),
                    'version' => (string) filemtime($path),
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
                $filePath     = $payload['filePath'];
                abort_unless(Storage::disk('local')->exists($filePath), 404, 'Employee document not found.');
                // Use Storage::disk('local')->path() to correctly resolve the absolute path
                $absolutePath = Storage::disk('local')->path($filePath);
                $fileName     = $payload['originalName'] ?? basename($filePath);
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
                abort(403, 'Employee documents are read-only.');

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
}