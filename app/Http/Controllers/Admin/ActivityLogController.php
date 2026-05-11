<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request)
    {
        $query = ActivityLog::orderBy('created_at', 'desc');

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('causer_name', 'like', "%{$request->search}%")
                  ->orWhere('description', 'like', "%{$request->search}%");
            });
        }

        $logs    = $query->paginate(15)->withQueryString();
        $actions = ActivityLog::distinct()->pluck('action')->sort()->values();

        return view('admin.logs.index', compact('logs', 'actions'));
    }
}