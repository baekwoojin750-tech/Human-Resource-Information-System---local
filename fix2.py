with open("app/Http/Controllers/ProfileController.php", "r", encoding="latin-1") as f:
    lines = f.readlines()

# Find start and end of the entire broken getDocumentFilesAdmin block
start = None
end = None

for i, line in enumerate(lines):
    if "public function getDocumentFilesAdmin" in line:
        start = i
    if start is not None and end is None:
        # The function ends at the } followed by a public function
        if i > start + 5 and line.strip() == "}" :
            # Check if next non-empty line is a new method or end of class
            for j in range(i+1, min(i+5, len(lines))):
                if lines[j].strip():
                    if "public function" in lines[j] or lines[j].strip() == "}":
                        end = i
                        break
            if end:
                break

print(f"Block runs from line {start+1} to {end+1}")
print("--- START ---")
for i in range(start, min(start+5, len(lines))):
    print(f"{i+1}: {lines[i]}", end="")
print("--- END ---")
for i in range(max(0,end-2), min(end+3, len(lines))):
    print(f"{i+1}: {lines[i]}", end="")

# Replace the entire broken block with a clean version
clean_method = '''    // =========================================================================
    // LIST UPLOADED FILES FOR A SLOT - ADMIN
    // =========================================================================

    public function getDocumentFilesAdmin(string $key)
    {
        $admin = Auth::guard(\'admin\')->user();

        if (!$admin) {
            return response()->json([\'message\' => \'Unauthenticated.\'], 401);
        }

        $key      = strtoupper(trim($key));
        $storedId = $this->adminStoredId($admin->id);

        if (!in_array($key, EmployeeDocument::allowedKeys(), true)) {
            return response()->json([\'message\' => "Invalid document key: {$key}"], 422);
        }

        $docs = EmployeeDocument::where(\'employee_id\', $storedId)
            ->where(\'document_type\', $key)
            ->whereNotNull(\'file_path\')
            ->where(\'file_path\', \'!=\', \'\')
            ->orderByDesc(\'created_at\')
            ->get()
            ->map(fn(EmployeeDocument $doc) => [
                \'name\'         => $doc->original_name,
                \'size\'         => $doc->size,
                \'mime\'         => $doc->mime_type,
                \'created_at\'   => $doc->created_at?->format(\'M d, Y h:i A\') ?? \'\',
                \'id\'           => $doc->id,
                \'download_url\' => route(\'admin.profile.document.download\',
                                    [\'type\' => $doc->document_type]),
                \'view_url\'     => route(\'admin.profile.document.collabora-view\',
                                    [\'type\' => $doc->document_type]),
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
        $employee = Auth::guard(\'employee\')->user();

        if (!$employee) {
            return response()->json([\'message\' => \'Unauthenticated.\'], 401);
        }

        $key = strtoupper(trim($key));

        if (!in_array($key, EmployeeDocument::allowedKeys(), true)) {
            return response()->json([\'message\' => "Invalid document key: {$key}"], 422);
        }

        $docs = EmployeeDocument::where(\'employee_id\', $employee->id)
            ->where(\'document_type\', $key)
            ->whereNotNull(\'file_path\')
            ->where(\'file_path\', \'!=\', \'\')
            ->orderByDesc(\'created_at\')
            ->get()
            ->map(fn(EmployeeDocument $doc) => [
                \'name\'         => $doc->original_name,
                \'size\'         => $doc->size,
                \'mime\'         => $doc->mime_type,
                \'created_at\'   => $doc->created_at?->format(\'M d, Y h:i A\') ?? \'\',
                \'id\'           => $doc->id,
                \'download_url\' => route(\'employee.profile.document.download\',
                                    [\'type\' => $doc->document_type]),
                \'view_url\'     => route(\'employee.profile.document.collabora-view\',
                                    [\'type\' => $doc->document_type]),
            ])
            ->values()
            ->toArray();

        return response()->json($docs);
    }
'''

if start is not None and end is not None:
    new_lines = lines[:start] + [clean_method] + lines[end+1:]
    with open("app/Http/Controllers/ProfileController.php", "w", encoding="latin-1") as f:
        f.writelines(new_lines)
    print("\nFile repaired successfully!")
else:
    print("\nERROR: Could not find block boundaries")
