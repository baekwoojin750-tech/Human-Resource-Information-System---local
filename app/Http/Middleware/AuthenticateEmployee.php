<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateEmployee
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::guard('employee')->check()) {

            // XHR / AJAX requests (e.g. document upload from profile blade)
            // must receive a 401 JSON response — NOT a redirect.
            // A redirect makes the JS think the upload succeeded (302 → 200)
            // while actually nothing was saved.
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login')
                ->withErrors(['username' => 'Please log in to access this page.']);
        }

        return $next($request);
    }
}