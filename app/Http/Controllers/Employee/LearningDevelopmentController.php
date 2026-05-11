<?php

namespace App\Http\Controllers\Employee;

use App\Http\Controllers\Controller;
use App\Models\LearningDevelopment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LearningDevelopmentController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:employee');
    }

    private function employee()
    {
        return Auth::guard('employee')->user();
    }

    private function rules(): array
    {
        return [
            'title_of_learning_development' => ['required', 'string', 'max:500'],
            'conducted_sponsored_by'        => ['nullable', 'string', 'max:255'],
            'date_from'                     => ['nullable', 'date'],
            'date_to'                       => ['nullable', 'date', 'after_or_equal:date_from'],
            'division_province'             => ['nullable', 'string', 'max:255'],
        ];
    }

    public function store(Request $request)
    {
        $validated = $request->validate($this->rules());

        $record = LearningDevelopment::create([
            'user_id'   => $this->employee()->id,
            'user_type' => 'employee',
            ...$validated,
        ]);

        return $request->expectsJson()
            ? response()->json($record->fresh())
            : back()->with('success', 'L&D record added successfully.');
    }

    public function update(Request $request, LearningDevelopment $learningDevelopment)
    {
        abort_unless(
            $learningDevelopment->user_id === $this->employee()->id &&
            $learningDevelopment->user_type === 'employee',
            403
        );

        $learningDevelopment->update($request->validate($this->rules()));

        return $request->expectsJson()
            ? response()->json($learningDevelopment->fresh())
            : back()->with('success', 'L&D record updated successfully.');
    }

    public function destroy(LearningDevelopment $learningDevelopment)
    {
        abort_unless(
            $learningDevelopment->user_id === $this->employee()->id &&
            $learningDevelopment->user_type === 'employee',
            403
        );

        $learningDevelopment->delete();

        if (request()->expectsJson()) {
            return response()->json(['message' => 'Record deleted successfully.']);
        }

        return back()->with('success', 'L&D record deleted successfully.');
    }

    // ── ADDED: Bulk Delete ────────────────────────────────────────────────────
    public function bulkDestroy(Request $request)
    {
        $ids = $request->input('ids', []);

        if (empty($ids)) {
            return response()->json(['message' => 'No records selected.'], 422);
        }

        // Scope to only this employee's own records
        $deleted = LearningDevelopment::whereIn('id', $ids)
            ->where('user_id', $this->employee()->id)
            ->where('user_type', 'employee')
            ->delete();

        return response()->json([
            'message' => 'Records deleted successfully.',
            'deleted' => $deleted,
        ]);
    }
}