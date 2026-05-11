<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Employee;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::guard('admin')->check()) {
            return redirect()->route('admin.profile');
        }
        if (Auth::guard('employee')->check()) {
            return redirect()->route('employee.profile');
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|string',
        ]);

        // ── Check Admin ───────────────────────────────────────────────────────
        $admin = Admin::where('email', $request->email)
                      ->where('status', 'active')
                      ->first();

        if ($admin && Hash::check($request->password, $admin->password)) {
            Auth::guard('admin')->login($admin, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->intended(route('admin.profile'));
        }

        // ── Check Employee ────────────────────────────────────────────────────
        $employee = Employee::where('email', $request->email)
                            ->where('status', 'active')
                            ->first();

        if ($employee && Hash::check($request->password, $employee->password)) {
            Auth::guard('employee')->login($employee, $request->boolean('remember'));
            $request->session()->regenerate();
            return redirect()->intended(route('employee.profile'));
        }

        // ── Failed ────────────────────────────────────────────────────────────
        return back()
            ->withErrors(['email' => 'Invalid credentials or account is inactive.'])
            ->withInput($request->only('email'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();
        Auth::guard('employee')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}