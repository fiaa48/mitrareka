<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureEmployeeIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('employee_authenticated')) {
            return redirect()->route('attendance.login')->with('status', 'Silakan login karyawan terlebih dahulu.');
        }

        return $next($request);
    }
}
