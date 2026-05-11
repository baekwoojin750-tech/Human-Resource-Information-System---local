<?php

namespace App\Http\Controllers;

use App\Models\File;
use App\Models\Folder;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

abstract class BaseFileManagementController extends Controller
{
    /**
     * Each subclass declares which guard it uses: 'admin' or 'employee'
     */
    abstract protected function guardName(): string;

    /**
     * Returns [user, ownerType, ownerId] for the authenticated guard.
     */
    protected function owner(): array
    {
        $guard = $this->guardName();
        return [Auth::guard($guard)->user(), $guard, Auth::guard($guard)->id()];
    }

    // ── File Management ───────────────────────────────────────────────────────

    public function index(Request $request)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $folderId = $request->query('folder');

        $currentFolder = $folderId
            ? Folder::forOwner($ownerType, $ownerId)->findOrFail($folderId)
            : null;

        $folders = Folder::forOwner($ownerType, $ownerId)
            ->where('parent_id', $folderId)
            ->orderBy('name')
            ->get();

        $files = File::forOwner($ownerType, $ownerId)
            ->active()
            ->where('folder_id', $folderId)
            ->orderBy('created_at', 'desc')
            ->get();

        $breadcrumbs = $this->buildBreadcrumbs($currentFolder);

        return view($this->viewPath('files.index'), compact('folders', 'files', 'currentFolder', 'breadcrumbs'));
    }

    public function createFolder(Request $request)
    {
        $request->validate(['name' => 'required|string|max:255', 'parent_id' => 'nullable|integer']);
        [$user, $ownerType, $ownerId] = $this->owner();

        $folder = Folder::create([
            'name'       => $request->name,
            'parent_id'  => $request->parent_id ?: null,
            'owner_type' => $ownerType,
            'owner_id'   => $ownerId,
        ]);

        ActivityLog::record('created_folder', "Created folder \"{$folder->name}\"", $user, $folder);

        return back()->with('success', 'Folder created successfully.');
    }

    public function upload(Request $request)
    {
        $request->validate([
            'file'      => 'required|file|max:102400',
            'folder_id' => 'nullable|integer',
        ]);

        [$user, $ownerType, $ownerId] = $this->owner();

        $uploaded     = $request->file('file');
        $originalName = $uploaded->getClientOriginalName();
        $path         = $uploaded->store("files/{$ownerType}/{$ownerId}", 'local');

        $file = File::create([
            'folder_id'     => $request->folder_id ?: null,
            'name'          => $originalName,
            'original_name' => $originalName,
            'path'          => $path,
            'size'          => $uploaded->getSize(),
            'mime_type'     => $uploaded->getMimeType(),
            'owner_type'    => $ownerType,
            'owner_id'      => $ownerId,
        ]);

        ActivityLog::record('uploaded', "Uploaded file \"{$originalName}\"", $user, $file);

        return back()->with('success', 'File uploaded successfully.');
    }

    public function download($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->findOrFail($id);

        ActivityLog::record('downloaded', "Downloaded file \"{$file->original_name}\"", $user, $file);

        return Storage::disk('local')->download($file->path, $file->original_name);
    }

    public function preview($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->findOrFail($id);

        if (!str_contains($file->mime_type ?? '', 'image')) {
            abort(404);
        }

        return Storage::disk('local')->response($file->path, $file->original_name, [
            'Content-Type'  => $file->mime_type,
            'Cache-Control' => 'private, max-age=300',
        ]);
    }

    public function view($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->findOrFail($id);

        // Encode the file ID for Collabora editor
        $fileId = 'fm::' . ltrim($file->path, '/\\');

        return redirect()->route('collabora.viewer.by.id', ['id' => $id]);
    }

    public function destroy($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->findOrFail($id);

        $file->update(['is_archived' => true, 'archived_at' => now()]);

        ActivityLog::record('archived', "Moved file \"{$file->original_name}\" to archive", $user, $file);

        return back()->with('success', 'File moved to archive.');
    }

    public function archive($id)
    {
        return $this->destroy($id);
    }

    public function rename(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->findOrFail($id);

        $oldName = $file->name;
        $file->update(['name' => $request->name]);

        ActivityLog::record('renamed', "Renamed file \"{$oldName}\" to \"{$file->name}\"", $user, $file);

        return back()->with('success', 'File renamed successfully.');
    }

    public function copy($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $original = File::forOwner($ownerType, $ownerId)->findOrFail($id);

        // Copy the physical file on disk
        $ext         = pathinfo($original->path, PATHINFO_EXTENSION);
        $newPath     = "files/{$ownerType}/{$ownerId}/" . uniqid() . ($ext ? ".{$ext}" : '');
        Storage::disk('local')->copy($original->path, $newPath);

        $copyName = 'Copy of ' . $original->name;

        $copy = File::create([
            'folder_id'     => $original->folder_id,
            'name'          => $copyName,
            'original_name' => $copyName,
            'path'          => $newPath,
            'size'          => $original->size,
            'mime_type'     => $original->mime_type,
            'owner_type'    => $ownerType,
            'owner_id'      => $ownerId,
        ]);

        ActivityLog::record('copied', "Copied file \"{$original->original_name}\"", $user, $copy);

        return back()->with('success', 'File copied successfully.');
    }

    public function destroyFolder($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $folder = Folder::forOwner($ownerType, $ownerId)->findOrFail($id);

        ActivityLog::record('deleted_folder', "Deleted folder \"{$folder->name}\"", $user, $folder);
        $folder->delete();

        return back()->with('success', 'Folder deleted.');
    }

    // ── Archive Management ────────────────────────────────────────────────────

    public function archiveIndex()
    {
        [$user, $ownerType, $ownerId] = $this->owner();

        $files = File::forOwner($ownerType, $ownerId)
            ->archived()
            ->orderBy('archived_at', 'desc')
            ->get();

        return view($this->viewPath('archived.index'), compact('files'));
    }

    public function restore($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->archived()->findOrFail($id);

        $file->update(['is_archived' => false, 'archived_at' => null]);

        ActivityLog::record('restored', "Restored file \"{$file->original_name}\"", $user, $file);

        return back()->with('success', 'File restored successfully.');
    }

    public function archiveDestroy($id)
    {
        [$user, $ownerType, $ownerId] = $this->owner();
        $file = File::forOwner($ownerType, $ownerId)->archived()->findOrFail($id);

        Storage::disk('local')->delete($file->path);
        ActivityLog::record('deleted', "Permanently deleted file \"{$file->original_name}\"", $user, $file);
        $file->delete();

        return back()->with('success', 'File permanently deleted.');
    }

    // ── Private Helpers ───────────────────────────────────────────────────────

    /**
     * Builds the view path prefix based on the guard name.
     * e.g. viewPath('files.index') → 'admin.files.index'
     */
    private function viewPath(string $view): string
    {
        return $this->guardName() . '.' . $view;
    }

    private function buildBreadcrumbs(?Folder $folder): array
    {
        $crumbs = [];
        while ($folder) {
            array_unshift($crumbs, $folder);
            $folder = $folder->parent;
        }
        return $crumbs;
    }
}