<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use App\Models\Employee;
use App\Models\LearningDevelopment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx as XlsxWriter;

class LearningDevelopmentController extends Controller
{
    private function admin()
    {
        return Auth::guard('admin')->user();
    }

    private function rules(): array
    {
        return [
            'user_id'                       => ['required', 'integer'],
            'user_type'                     => ['required', 'in:employee,admin'],
            'title_of_learning_development' => ['required', 'string', 'max:500'],
            'conducted_sponsored_by'        => ['nullable', 'string', 'max:255'],
            'date_from'                     => ['nullable', 'date'],
            'date_to'                       => ['nullable', 'date', 'after_or_equal:date_from'],
            'division_province'             => ['nullable', 'string', 'max:255'],
        ];
    }

    private function applyFilters($query, ?string $filterUser, ?string $dateFrom, ?string $dateTo, ?string $search): void
    {
        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title_of_learning_development', 'like', "%{$search}%")
                  ->orWhere('conducted_sponsored_by', 'like', "%{$search}%");
            });
        }

        if ($filterUser) {
            if (str_starts_with($filterUser, 'admin_')) {
                $adminId = (int) str_replace('admin_', '', $filterUser);
                $query->where('user_type', 'admin')->where('user_id', $adminId);
            } elseif (str_starts_with($filterUser, 'employee_')) {
                $empId = (int) str_replace('employee_', '', $filterUser);
                $query->where('user_type', 'employee')->where('user_id', $empId);
            }
        }

        if ($dateFrom) {
            $query->whereDate('date_from', '>=', $dateFrom);
        }

        if ($dateTo) {
            $query->whereDate('date_to', '<=', $dateTo);
        }
    }

    public function index(Request $request)
    {
        $search     = $request->input('search', '');
        $filterUser = $request->input('user_id', '');
        $dateFrom   = $request->input('date_from', '');
        $dateTo     = $request->input('date_to', '');

        $query = LearningDevelopment::query();
        $this->applyFilters($query, $filterUser, $dateFrom, $dateTo, $search);

        $records   = $query->orderBy('date_from', 'desc')->paginate(20)->withQueryString();
        $employees = Employee::orderBy('full_name')->get();
        $admins    = Admin::orderBy('full_name')->get();

        return view('admin.learning-development.index', compact(
            'records',
            'employees',
            'admins',
            'search',
            'filterUser',
            'dateFrom',
            'dateTo',
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $record = LearningDevelopment::create($validated);

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($record->fresh());
        }

        return redirect()->back()->with('success', 'L&D record added successfully.');
    }

    public function export(Request $request)
    {
        $search     = $request->input('search', '');
        $filterUser = $request->input('user_id', '');
        $dateFrom   = $request->input('date_from', '');
        $dateTo     = $request->input('date_to', '');

        $query = LearningDevelopment::query();
        $this->applyFilters($query, $filterUser, $dateFrom, $dateTo, $search);
        $records = $query->orderBy('user_type')->orderBy('user_id')->orderBy('date_from', 'desc')->get();

        $employeeNames     = Employee::pluck('full_name', 'id');
        $adminNames        = Admin::pluck('full_name', 'id');
        $employeePositions = Employee::pluck('position', 'id');
        $adminPositions    = Admin::pluck('position', 'id');
        $employeeGrades    = Employee::pluck('salary_grade', 'id');
        $adminGrades       = Admin::pluck('salary_grade', 'id');

        // Group by user_type first, then by person
        $groupedByType = ['employee' => [], 'admin' => []];
        foreach ($records as $row) {
            $type = $row->user_type;
            $key  = $type . '_' . $row->user_id;

            if ($type === 'admin') {
                $name     = $adminNames->get($row->user_id, '—');
                $position = $adminPositions->get($row->user_id, '');
                $grade    = $adminGrades->get($row->user_id, '');
            } else {
                $name     = $employeeNames->get($row->user_id, '—');
                $position = $employeePositions->get($row->user_id, '');
                $grade    = $employeeGrades->get($row->user_id, '');
            }

            $displayName = $name
                . ($position ? "\n" . $position : '')
                . ($grade    ? "\nSG-" . $grade  : '');

            if (!isset($groupedByType[$type][$key])) {
                $groupedByType[$type][$key] = ['name' => $displayName, 'records' => [], 'grade' => (int)($type === 'admin' ? $adminGrades->get($row->user_id, 0) : $employeeGrades->get($row->user_id, 0))];
            }
            $groupedByType[$type][$key]['records'][] = $row;
        }

        // Sort each section by salary grade DESC, then by name ASC (matches actual file order)
        foreach (['employee', 'admin'] as $type) {
            uasort($groupedByType[$type], function ($a, $b) {
                if ($b['grade'] !== $a['grade']) {
                    return $b['grade'] - $a['grade']; // higher SG first
                }
                return strcmp($a['name'], $b['name']); // A–Z within same SG
            });
        }

        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('DAVAO DEL SUR');

        // ── Style helpers ─────────────────────────────────────────
        $thinBorder = [
            'borders' => [
                'allBorders' => [
                    'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                    'color'       => ['rgb' => '000000'],
                ],
            ],
        ];

        $centerWrap = [
            'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
            'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            'wrapText'   => true,
        ];

        // ── Row 1: Title ──────────────────────────────────────────
        $sheet->mergeCells('A1:F1');
        $sheet->setCellValue('A1', 'Trainings Attended by Regional and Provincial Employees: 2016-' . date('Y'));
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 11, 'name' => 'Calibri'],
            'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                            'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(15.75);
        $sheet->getRowDimension(2)->setRowHeight(15.75);

        // ── Rows 3–4: Column headers ──────────────────────────────
        // Single-column headers that span rows 3-4
        foreach (['A', 'B', 'C', 'F'] as $col) {
            $sheet->mergeCells("{$col}3:{$col}4");
        }
        // Date of Activity spans D3:E3; sub-headers in row 4
        $sheet->mergeCells('D3:E3');

        $headerStyle = [
            'font'      => ['bold' => true, 'size' => 10, 'name' => 'Calibri'],
            'alignment' => $centerWrap,
            'borders'   => $thinBorder['borders'],
        ];

        $sheet->setCellValue('A3', 'Name of Participants');
        $sheet->setCellValue('B3', 'Training Title');
        $sheet->setCellValue('C3', 'Training Sponsor');
        $sheet->setCellValue('D3', 'Date of Activity');
        $sheet->setCellValue('D4', 'From');
        $sheet->setCellValue('E4', 'To');
        $sheet->setCellValue('F3', 'Division/Province');

        $sheet->getStyle('A3:F4')->applyFromArray($headerStyle);
        $sheet->getRowDimension(3)->setRowHeight(59.25);
        $sheet->getRowDimension(4)->setRowHeight(59.25);

        // ── Section label style ───────────────────────────────────
        $sectionStyle = [
            'font'      => ['bold' => true, 'size' => 11, 'name' => 'Calibri'],
            'alignment' => [
                'horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER,
                'vertical'   => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
            ],
            'borders' => $thinBorder['borders'],
        ];

        $sectionLabels = [
            'employee' => "PERMANENT EMPLOYEE'S",
            'admin'    => 'ADMINISTRATORS',
        ];

        $currentRow = 5;
        $empIdx     = 0;

        foreach (['employee', 'admin'] as $type) {
            $group = $groupedByType[$type];
            if (empty($group)) {
                continue;
            }

            // ── Section header spans 2 rows (matching template A5:F6 style) ──
            $sectionStart = $currentRow;
            $sectionEnd   = $currentRow + 1;
            $sheet->mergeCells("A{$sectionStart}:F{$sectionEnd}");
            $sheet->setCellValue("A{$sectionStart}", $sectionLabels[$type]);
            $sheet->getStyle("A{$sectionStart}")->applyFromArray($sectionStyle);
            $sheet->getRowDimension($sectionStart)->setRowHeight(15.75);
            $sheet->getRowDimension($sectionEnd)->setRowHeight(15.75);
            $currentRow += 2;

            // ── Person rows ───────────────────────────────────────
            foreach ($group as $person) {
                $recs     = $person['records'];
                $count    = count($recs);
                $startRow = $currentRow;
                $endRow   = $currentRow + $count - 1;

                if ($count > 1) {
                    $sheet->mergeCells("A{$startRow}:A{$endRow}");
                }
                $sheet->setCellValue("A{$startRow}", $person['name']);
                $sheet->getStyle("A{$startRow}")->applyFromArray([
                    'font'      => ['bold' => true, 'size' => 10, 'name' => 'Calibri'],
                    'alignment' => $centerWrap,
                    'borders'   => $thinBorder['borders'],
                ]);

                foreach ($recs as $rec) {
                    $dataStyle = [
                        'font'      => ['size' => 10, 'name' => 'Calibri'],
                        'borders'   => $thinBorder['borders'],
                        'alignment' => [
                            'vertical' => \PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER,
                            'wrapText' => true,
                        ],
                    ];

                    $sheet->setCellValue("B{$currentRow}", $rec->title_of_learning_development);
                    $sheet->setCellValue("C{$currentRow}", $rec->conducted_sponsored_by ?? '');
                    $sheet->setCellValue("D{$currentRow}", $rec->date_from?->format('m/d/Y') ?? '');
                    $sheet->setCellValue("E{$currentRow}", $rec->date_to?->format('m/d/Y') ?? '');
                    $sheet->setCellValue("F{$currentRow}", $rec->division_province ?? '');

                    $sheet->getStyle("B{$currentRow}:F{$currentRow}")->applyFromArray($dataStyle);
                    $sheet->getStyle("D{$currentRow}:E{$currentRow}")->getAlignment()
                        ->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
                    $sheet->getRowDimension($currentRow)->setRowHeight(28);
                    $currentRow++;
                }
                $empIdx++;
            }

            // Spacer row between sections
            $sheet->getRowDimension($currentRow)->setRowHeight(6);
            $currentRow++;
        }

        // ── Column widths (matching template exactly) ─────────────
        $sheet->getColumnDimension('A')->setWidth(30.63);
        $sheet->getColumnDimension('B')->setWidth(68.75);
        $sheet->getColumnDimension('C')->setWidth(42.63);
        $sheet->getColumnDimension('D')->setWidth(12.63);
        $sheet->getColumnDimension('E')->setWidth(12.63);
        $sheet->getColumnDimension('F')->setWidth(24.63);

        // ── Print / Page setup ────────────────────────────────────
        $sheet->getPageSetup()
            ->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE)
            ->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A3)
            ->setFitToPage(true)
            ->setFitToWidth(1)
            ->setFitToHeight(0);

        $sheet->getPageMargins()
            ->setTop(0.5)
            ->setRight(0.3)
            ->setBottom(0.5)
            ->setLeft(0.3)
            ->setHeader(0.3)
            ->setFooter(0.3);

        $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(1, 4);

        $sheet->freezePane('A5');

        $filename = 'learning-development-' . now()->format('Y-m-d') . '.xlsx';
        $writer   = new XlsxWriter($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => "attachment; filename=\"{$filename}\"",
            'Cache-Control'       => 'max-age=0',
        ]);
    }

    public function edit(LearningDevelopment $learningDevelopment)
    {
        return redirect()->route('admin.learning-development.index');
    }

    public function update(Request $request, LearningDevelopment $learningDevelopment)
    {
        $learningDevelopment->update($request->validate($this->rules()));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json($learningDevelopment->fresh());
        }

        return redirect()->back()->with('success', 'L&D record updated successfully.');
    }

    public function destroy(LearningDevelopment $learningDevelopment)
    {
        $learningDevelopment->delete();

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json(['message' => 'Record deleted successfully.']);
        }

        return redirect()->back()->with('success', 'L&D record deleted successfully.');
    }

    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json(['message' => 'No records selected.'], 422);
        }

        $deleted = LearningDevelopment::whereIn('id', $ids)
            ->where('user_id', Auth::guard('admin')->id())
            ->where('user_type', 'admin')
            ->delete();

        return response()->json([
            'message' => 'Records deleted successfully.',
            'deleted' => $deleted,
        ]);
    }
}