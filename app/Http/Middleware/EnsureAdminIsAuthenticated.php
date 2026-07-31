<?php

namespace App\Http\Middleware;

use App\Models\AdminProfile;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminIsAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('admin_authenticated')) {
            return redirect()->route('admin.login')->with('status', 'Silakan login admin terlebih dahulu.');
        }

        if (! $request->session()->get('admin_id')) {
            $admin = AdminProfile::query()->where('is_active', true)->first() ?? AdminProfile::current();
            $request->session()->put('admin_id', $admin->id);
            $request->session()->put('admin_username', $admin->loginUsername());
        }

        if (! AdminProfile::query()
            ->whereKey($request->session()->get('admin_id'))
            ->where('is_active', true)
            ->exists()) {
            $request->session()->forget(['admin_authenticated', 'admin_id', 'admin_username']);

            return redirect()->route('admin.login')->with('status', 'Sesi admin sudah tidak aktif. Silakan login kembali.');
        }

        $response = $next($request);

        $response->headers->set('Cache-Control', 'no-store, no-cache, must-revalidate, max-age=0');
        $response->headers->set('Pragma', 'no-cache');
        $response->headers->set('Expires', 'Fri, 01 Jan 1990 00:00:00 GMT');

        return $response;
    }
}
