with open("app/Http/Controllers/ProfileController.php", "r", encoding="latin-1") as f:
    lines = f.readlines()

admin_func_start = None
employee_injected_start = None
employee_injected_end = None

for i, line in enumerate(lines):
    if "public function getDocumentFilesAdmin" in line:
        admin_func_start = i
        print(f"Found admin func at line {i+1}")
    if "LIST UPLOADED FILES FOR A SLOT" in line and employee_injected_start is None and admin_func_start is not None:
        if i > admin_func_start:
            employee_injected_start = i - 1
            print(f"Found injected block start at line {i+1}")
    if employee_injected_start is not None and employee_injected_end is None:
        if i > employee_injected_start + 5 and line.strip() == "}":
            employee_injected_end = i
            print(f"Found injected block end at line {i+1}")
            break

print(f"Admin func starts at line: {admin_func_start + 1 if admin_func_start else 'NOT FOUND'}")
print(f"Injected block: {employee_injected_start + 1 if employee_injected_start else 'NOT FOUND'} to {employee_injected_end + 1 if employee_injected_end else 'NOT FOUND'}")

if employee_injected_start is not None and employee_injected_end is not None:
    new_lines = lines[:employee_injected_start] + lines[employee_injected_end + 1:]
    with open("app/Http/Controllers/ProfileController.php", "w", encoding="latin-1") as f:
        f.writelines(new_lines)
    print("Fixed! Injected block removed.")
else:
    print("Could not find block - printing lines 580-600 for debug:")
    for i, line in enumerate(lines[579:605], start=580):
        print(f"{i}: {line}", end="")
