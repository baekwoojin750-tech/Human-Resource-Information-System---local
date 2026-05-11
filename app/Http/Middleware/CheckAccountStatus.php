<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAccountStatus
{
    /**
     * Redirect the user to the deactivated page if their account is inactive.
     * This middleware should run after auth guards so $user is available.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check admin guard
        $admin = auth('admin')->user();
        if ($admin && $admin->status === 'inactive') {
            auth('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('deactivated');
        }

        // Check employee guard
        $employee = auth('employee')->user();
        if ($employee && $employee->status === 'inactive') {
            auth('employee')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            return redirect()->route('deactivated');
        }

        return $next($request);
    }
}