<?php

namespace App\Http\Controllers;

use App\Models\AdminProfile;
use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->session()->get('admin_authenticated')) {
            return redirect('/admin');
        }

        return view('admin.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $isValidUsername = hash_equals(config('admin.username'), $credentials['username']);
        $isValidPassword = hash_equals(config('admin.password'), $credentials['password']);

        if (! $isValidUsername || ! $isValidPassword) {
            return back()
                ->withErrors(['username' => 'Username atau password admin salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_username', $credentials['username']);

        return redirect()->intended('/admin')->with('status', 'Berhasil masuk ke admin panel.');
    }

    public function settings(): View
    {
        return view('admin.settings');
    }

    public function services(): View
    {
        return view('admin.services');
    }

    public function portfolio(): View
    {
        return view('admin.portfolio');
    }

    public function profile(): View
    {
        return view('admin.profile', [
            'adminProfile' => AdminProfile::current(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = AdminProfile::current();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if ($request->hasFile('photo')) {
            if ($profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }

            $data['photo_path'] = $request->file('photo')->store('admin-profiles', 'public');
        }

        unset($data['photo']);

        $profile->update($data);

        return back()->with('status', 'Profil admin berhasil diperbarui.');
    }

    public function inbox(): View
    {
        $unreadMessagesCount = ContactMessage::query()
            ->whereNull('read_at')
            ->count();

        $messages = ContactMessage::query()
            ->latest()
            ->get();

        ContactMessage::query()
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        return view('admin.inbox', compact('messages', 'unreadMessagesCount'));
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/admin/login')->with('status', 'Admin berhasil logout.');
    }
}
