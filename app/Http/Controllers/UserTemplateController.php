<?php

namespace App\Http\Controllers;

use App\Models\UserTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UserTemplateController extends Controller
{
    public function index()
    {
        $user = $this->getCurrentUser();

        $templates = UserTemplate::forUser($user['id'], $user['type'])
            ->orderBy('template_key')
            ->get()
            ->keyBy('template_key');

        $slotMeta = $this->getTemplateSlotMeta();

        foreach ($slotMeta as $key => &$slot) {
            $userTemplate = $templates->get($key);
            $slot['has_template']         = $userTemplate !== null;
            $slot['template_size']        = $userTemplate?->formattedSize() ?? null;
            $slot['template_uploaded_at'] = $userTemplate?->created_at?->format('M j, Y') ?? null;
            $slot['edit_url'] = $userTemplate ? route('collabora.user-template.editor', [
                'userId'   => $user['id'],
                'userType' => $user['type'],
                'key'      => $key,
            ]) : null;
            // Always provide a view URL — UserTemplateController::view() handles
            // the fallback to the default template when none has been uploaded yet.
            $slot['view_url'] = route('collabora.user-template.view', [
                'userId'   => $user['id'],
                'userType' => $user['type'],
                'key'      => $key,
            ]);
            $slot['download_url'] = $userTemplate ? route('collabora.user-template.download', [
                'userId'   => $user['id'],
                'userType' => $user['type'],
                'key'      => $key,
            ]) : null;
        }

        return response()->json([
            'templates' => array_values($slotMeta),
            'user'      => $user,
        ]);
    }

    public function upload(Request $request)
    {
        $user = $this->getCurrentUser();

        $request->validate([
            'template_key'  => ['required', 'string', 'in:' . implode(',', UserTemplate::allowedKeys())],
            'template_file' => ['required', 'file', 'max:102400'],
        ]);

        $key  = strtoupper(trim($request->input('template_key')));
        $file = $request->file('template_file');

        $allowedMimes = $this->getAllowedMimesForKey($key);
        if (! in_array($file->getMimeType(), $allowedMimes)) {
            throw ValidationException::withMessages([
                'template_file' => "Invalid file type for {$key}.",
            ]);
        }

        $path = $file->store("user-templates/{$user['type']}/{$user['id']}", 'private');

        UserTemplate::updateOrCreate(
            ['user_id' => $user['id'], 'user_type' => $user['type'], 'template_key' => $key],
            [
                'file_path'     => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type'     => $file->getMimeType(),
                'size'          => $file->getSize(),
            ]
        );

        return response()->json(['message' => 'Template uploaded successfully.', 'template_key' => $key]);
    }

    public function delete(string $key)
    {
        $user     = $this->getCurrentUser();
        $template = UserTemplate::forUserAndKey($user['id'], $user['type'], $key)->firstOrFail();
        Storage::disk('private')->delete($template->file_path);
        $template->delete();
        return response()->json(['message' => 'Template deleted successfully.', 'template_key' => $key]);
    }

    public function download(string $userId, string $userType, string $key)
    {
        $this->verifyOwnership((int) $userId, $userType);
        $template = UserTemplate::forUserAndKey((int) $userId, $userType, $key)->firstOrFail();
        return Storage::disk('private')->download($template->file_path, $template->original_name);
    }

    public function edit(string $userId, string $userType, string $key)
    {
        $user = $this->getCurrentUser();
        abort_unless($user['id'] === (int) $userId && $user['type'] === $userType, 403, 'Access denied.');
        $this->ensureUserTemplate($user, $key);
        return app(CollaboraController::class)->editorUserTemplate((int) $userId, $userType, $key);
    }

    public function view(string $userId, string $userType, string $key)
{
    $user    = $this->getCurrentUser();
    $isAdmin = Auth::guard('admin')->check();
    if (! $isAdmin) {
        abort_unless($user['id'] === (int) $userId && $user['type'] === $userType, 403, 'Access denied.');
    }

    $template = UserTemplate::forUserAndKey((int) $userId, $userType, strtoupper($key))->first();
    if (! $template) {
        return app(CollaboraController::class)->view($key);
    }

    return app(CollaboraController::class)->viewerUserTemplate((int) $userId, $userType, $key);
}

    // ── Helpers ───────────────────────────────────────────────────────────────

    private function getCurrentUser(): array
    {
        if (Auth::guard('admin')->check()) {
            $admin = Auth::guard('admin')->user();
            return ['id' => $admin->id, 'type' => 'admin'];
        }
        if (Auth::guard('employee')->check()) {
            $employee = Auth::guard('employee')->user();
            return ['id' => $employee->id, 'type' => 'employee'];
        }
        abort(401, 'Unauthenticated.');
    }

    private function verifyOwnership(int $userId, string $userType): void
    {
        $currentUser = $this->getCurrentUser();
        abort_unless($currentUser['id'] === $userId && $currentUser['type'] === $userType, 403, 'Access denied.');
    }

    private function ensureUserTemplate(array $user, string $key): UserTemplate
    {
        $key      = strtoupper(trim($key));
        $template = UserTemplate::forUserAndKey($user['id'], $user['type'], $key)->first();
        if ($template) return $template;

        $defaultPath = $this->resolveDefaultTemplatePath($key);
        abort_unless($defaultPath && file_exists($defaultPath), 404, 'Default template file not found.');

        $extension   = pathinfo($defaultPath, PATHINFO_EXTENSION);
        $storagePath = "user-templates/{$user['type']}/{$user['id']}/{$key}.{$extension}";

        Storage::disk('private')->put($storagePath, file_get_contents($defaultPath));

        return UserTemplate::create([
            'user_id'       => $user['id'],
            'user_type'     => $user['type'],
            'template_key'  => $key,
            'file_path'     => $storagePath,
            'original_name' => basename($defaultPath),
            'mime_type'     => mime_content_type($defaultPath) ?: 'application/octet-stream',
            'size'          => filesize($defaultPath),
        ]);
    }

    private function resolveDefaultTemplatePath(string $key): ?string
    {
        foreach ([public_path("default_files/{$key}.*"), storage_path("app/default_files/{$key}.*")] as $pattern) {
            foreach (glob($pattern) as $path) {
                if (is_file($path)) return $path;
            }
        }
        return null;
    }

    private function getTemplateSlotMeta(): array
    {
        return [
            'PDS'     => ['key' => 'PDS',     'label' => 'Personal Data Sheet',             'type' => 'xlsx', 'category' => 'personal'],
            'WES'     => ['key' => 'WES',     'label' => 'Work Experience Sheet',           'type' => 'xlsx', 'category' => 'personal'],
            'SALN-1A' => ['key' => 'SALN-1A', 'label' => 'SALN 1-A',                        'type' => 'docx', 'category' => 'financial'],
            'SALN-1B' => ['key' => 'SALN-1B', 'label' => 'SALN 1-B',                        'type' => 'docx', 'category' => 'financial'],
            'SALN-1C' => ['key' => 'SALN-1C', 'label' => 'SALN 1-C',                        'type' => 'docx', 'category' => 'financial'],
            'IPCR'    => ['key' => 'IPCR',    'label' => 'PSA-IPCR',                        'type' => 'xlsx', 'category' => 'performance'],
            'LEAVE'   => ['key' => 'LEAVE',   'label' => 'Leave Application',               'type' => 'xlsx', 'category' => 'leave'],
            'ELC'     => ['key' => 'ELC',     'label' => 'Earned Leave Credit',             'type' => 'xlsx', 'category' => 'leave'],
            'SWORN'   => ['key' => 'SWORN',   'label' => 'Sworn Declaration',               'type' => 'docx', 'category' => 'legal'],
            'LD'      => ['key' => 'LD',      'label' => 'Learning and Development',        'type' => 'xlsx', 'category' => 'performance'],
            'ODP'     => ['key' => 'ODP',     'label' => 'Oath of Data Privacy',            'type' => 'pdf',  'category' => 'legal'],
            'FTS'     => ['key' => 'FTS',     'label' => 'Request for Flexi Time Schedule', 'type' => 'docx', 'category' => 'performance'],
        ];
    }

    private function getAllowedMimesForKey(string $key): array
    {
        return match ($key) {
            'PDS', 'WES', 'IPCR', 'LEAVE', 'ELC', 'LD' => [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.ms-excel',
            ],
            'SALN-1A', 'SALN-1B', 'SALN-1C', 'SWORN', 'FTS' => [
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/msword',
            ],
            'ODP' => ['application/pdf'],
            default => [
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'application/pdf',
            ],
        };
    }
}
