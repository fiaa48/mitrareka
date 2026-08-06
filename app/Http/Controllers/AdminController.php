<?php

namespace App\Http\Controllers;

use App\Models\AdminProfile;
use App\Models\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Services\AdminNotificationService;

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

        $adminProfile = AdminProfile::query()
            ->whereRaw('LOWER(username) = ?', [strtolower(trim($credentials['username']))])
            ->where('is_active', true)
            ->first();

        if (! $adminProfile || ! $adminProfile->passwordMatches($credentials['password'])) {
            return back()
                ->withErrors(['username' => 'Username atau password admin salah.'])
                ->onlyInput('username');
        }

        $request->session()->regenerate();
        $request->session()->put('admin_authenticated', true);
        $request->session()->put('admin_id', $adminProfile->id);
        
        $request->session()->put('admin_username', $adminProfile->loginUsername());

        return redirect()->intended('/admin')->with('status', 'Berhasil masuk ke admin.');
    }

    public function dashboard(): View
    {
        $servicesCount = \App\Models\ServiceOffering::count() + \App\Models\SurveyService::count();
        $constructionServicesCount = \App\Models\ServiceOffering::count();
        $nonConstructionServicesCount = \App\Models\SurveyService::count();
        $portfolioCount = \App\Models\PortfolioProject::count();
        $newsCount = \App\Models\InventoryItem::count();
        $employeesCount = \App\Models\Employee::count();
        $messagesCount = \App\Models\ContactMessage::count();
        $unreadMessagesCount = \App\Models\ContactMessage::whereNull('read_at')->count();
        $recentMessages = \App\Models\ContactMessage::latest()->take(5)->get();
        $recentAttendances = \App\Models\Attendance::with('employee')
            ->whereDate('attendance_date', today())
            ->orderBy('check_in_at', 'desc')
            ->take(5)
            ->get();
        $attendanceStatusCount = \App\Models\Attendance::whereDate('attendance_date', today())
            ->select('status', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        $todayAttendancesCount = \App\Models\Attendance::whereDate('attendance_date', today())->count();
        $attendanceChart = \App\Models\Attendance::select('attendance_date as date', \Illuminate\Support\Facades\DB::raw('count(*) as count'))
            ->groupBy('attendance_date')
            ->orderBy('attendance_date', 'desc')
            ->take(7)
            ->get()
            ->reverse()
            ->toArray();

        return view('admin.dashboard', compact(
            'servicesCount',
            'constructionServicesCount',
            'nonConstructionServicesCount',
            'portfolioCount',
            'newsCount',
            'employeesCount',
            'messagesCount',
            'unreadMessagesCount',
            'recentMessages',
            'recentAttendances',
            'attendanceStatusCount',
            'todayAttendancesCount',
            'attendanceChart'
        ));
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
        $adminProfile = AdminProfile::current();

        return view('admin.profile', [
            'adminProfile' => $adminProfile,
            'canEditCompanyContact' => $adminProfile->isSatria(),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $profile = AdminProfile::current();

        $rules = [
            'username' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('admin_profiles', 'username')->ignore($profile->id)],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'photo' => ['nullable', 'image', 'max:2048'],
            'notification_sound_enabled' => ['nullable', 'boolean'],
        ];

        if ($profile->isSatria()) {
            $rules += [
                'email' => ['required', 'email', 'max:255'],
                'whatsapp_phone' => ['required', 'string', 'max:50'],
                'instagram_url' => ['nullable', 'string', 'max:255'],
                'tiktok_url' => ['nullable', 'string', 'max:255'],
                'bank_relation' => ['nullable', 'string', 'max:255'],
                'addresses' => ['nullable', 'array'],
                'addresses.*.label' => ['nullable', 'string', 'max:80'],
                'addresses.*.address' => ['nullable', 'string', 'max:500'],
            ];
        }

        $data = $request->validate($rules);
        $data['notification_sound_enabled'] = $request->boolean('notification_sound_enabled');

        if ($request->hasFile('photo')) {
            if ($profile->photo_path) {
                Storage::disk('public')->delete($profile->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('admin-profiles', 'public');
        }

        unset($data['photo']);

        if ($profile->isSatria()) {
            $data['addresses'] = collect($data['addresses'] ?? [])
                ->map(fn ($address) => [
                    'label' => trim((string) ($address['label'] ?? 'Alamat Kantor')),
                    'address' => trim((string) ($address['address'] ?? '')),
                ])
                ->filter(fn ($address) => $address['address'] !== '')
                ->values()
                ->all();
        }

        $profile->update($data);
        $request->session()->put('admin_username', $profile->loginUsername());

        // ── Refresh data agar session terbaru ──
        $profile->refresh();
        if (Auth::check()) {
            $user = Auth::user();
            if ($user instanceof \Illuminate\Database\Eloquent\Model && method_exists($user, 'refresh')) {
                $user->refresh();
            }
        }

        return redirect('/admin?t=' . time())
            ->with('status', 'Profil admin berhasil diperbarui.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $profile = AdminProfile::current();
        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'new_password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (! $profile->passwordMatches($data['current_password'])) {
            return back()->withErrors(['current_password' => 'Kata sandi lama tidak sesuai.']);
        }

        $profile->setPassword($data['new_password']);
        $profile->save();

        return back()->with('status', 'Kata sandi berhasil diperbarui.');
    }

    public function admins(): View
    {
        $admins = AdminProfile::query()->orderBy('name')->get();
        $currentAdmin = AdminProfile::current();

        return view('admin.admins.index', [
            'admins' => $admins,
            'currentAdmin' => $currentAdmin,
            'canManageAdmins' => $currentAdmin->canManageAdmins(),
            'maxAdmins' => AdminProfile::MAX_ADMINS,
        ]);
    }

    public function createAdmin(): View|RedirectResponse
    {
        $this->authorizeSatria();

        if (AdminProfile::query()->count() >= AdminProfile::MAX_ADMINS) {
            return redirect('/admin/admins')->withErrors(['admins' => 'Maksimal hanya 5 akun admin.']);
        }

        return view('admin.admins.create');
    }

    public function storeAdmin(Request $request): RedirectResponse
    {
        $this->authorizeSatria();

        if (AdminProfile::query()->count() >= AdminProfile::MAX_ADMINS) {
            return back()->withErrors(['admins' => 'Maksimal hanya 5 akun admin.'])->withInput();
        }

        $data = $this->validateAdminPayload($request);

        $wantsSuperAdmin = ($data['role'] ?? null) === 'Super Admin';
        $pin = $data['pin'];
        unset($data['pin'], $data['pin_confirmation'], $data['password'], $data['password_confirmation']);

        DB::transaction(function () use ($data, $pin, $wantsSuperAdmin) {
            if ($wantsSuperAdmin) {
                $oldSuperAdmin = AdminProfile::query()->where('is_super_admin', true)->first();
                if ($oldSuperAdmin) {
                    // Pindahkan data kontak perusahaan ke admin baru
                    $data['email'] = $oldSuperAdmin->email;
                    $data['whatsapp_phone'] = $oldSuperAdmin->whatsapp_phone;
                    $data['instagram_url'] = $oldSuperAdmin->instagram_url;
                    $data['tiktok_url'] = $oldSuperAdmin->tiktok_url;
                    $data['bank_relation'] = $oldSuperAdmin->bank_relation;
                    $data['addresses'] = $oldSuperAdmin->addresses;
                    // Turunkan Super Admin lama jadi admin biasa & kosongkan kontaknya
                    $oldSuperAdmin->update([
                        'is_super_admin' => false,
                        'role' => 'Admin',
                        'email' => $oldSuperAdmin->email,
                        'whatsapp_phone' => null,
                        'instagram_url' => null,
                        'tiktok_url' => null,
                        'bank_relation' => null,
                        'addresses' => null,
                    ]);
                }

                $data['is_super_admin'] = true;
                $data['role'] = 'Super Admin';
            }

            $admin = new AdminProfile($data);
            $admin->setPassword($pin);
            $admin->is_active = true;
            $admin->save();
        });
        AdminNotificationService::notify(['type'=>'admin','title'=>'Admin baru berhasil ditambahkan: '.$data['name'],'body'=>'Ditambahkan oleh '.AdminProfile::current()->name,'url'=>'/admin/admins'],'super');

        return redirect('/admin/admins')->with('status', 'Admin berhasil ditambahkan.');
    }

    public function editAdmin(AdminProfile $admin): View
    {
        $current = AdminProfile::current();

        return view('admin.admins.edit', [
            'admin' => $admin,
            'canManageAdmins' => $current->canManageAdmins(),
        ]);
    }

    public function updateAdmin(Request $request, AdminProfile $admin): RedirectResponse
    {
        $current = AdminProfile::current();

        $rules = [
            'username' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('admin_profiles', 'username')->ignore($admin->id)],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'whatsapp_phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'string', 'min:4', 'confirmed'],
            'pin' => ['nullable', 'string', 'min:4'],
        ];

        if ($current->canManageAdmins()) {
            $rules['is_active'] = ['nullable', 'boolean'];
        }

        $data = $request->validate($rules);
        $wantsSuperAdmin = $current->canManageAdmins() && $request->input('role') === 'Super Admin';

        $password = $data['password'] ?? $data['pin'] ?? null;
        unset($data['password'], $data['password_confirmation'], $data['pin'], $data['pin_confirmation']);

        if ($current->canManageAdmins()) {
            $data['is_active'] = $request->boolean('is_active');
        } else {
            unset($data['is_active']);
            if ($data['role'] === 'Super Admin') {
                $data['role'] = $admin->role;
            }
        }

        DB::transaction(function () use ($admin, $current, $data, $password, $wantsSuperAdmin) {
            if ($wantsSuperAdmin && ! $admin->isSatria()) {
                // Pindahkan data kontak perusahaan dari Super Admin lama ke admin baru
                $data['email'] = $current->email;
                $data['whatsapp_phone'] = $current->whatsapp_phone;
                $data['instagram_url'] = $current->instagram_url;
                $data['tiktok_url'] = $current->tiktok_url;
                $data['bank_relation'] = $current->bank_relation;
                $data['addresses'] = $current->addresses;

                // Turunkan Super Admin lama (yang sedang login) jadi admin biasa
                // (kosongkan data kontak perusahaan dari akun lama, karena sudah dipindah)
                $current->update([
                    'is_super_admin' => false,
                    'role' => 'Admin',
                    'email' => $current->email,
                    'whatsapp_phone' => null,
                    'instagram_url' => null,
                    'tiktok_url' => null,
                    'bank_relation' => null,
                    'addresses' => null,
                ]);

                $data['is_super_admin'] = true;
                $data['role'] = 'Super Admin';
            }

            $admin->fill($data);

            if ($password) {
                $admin->setPassword($password);
            }

            $admin->save();
        });

        AdminNotificationService::notify(['type'=>'admin','title'=>'Akun admin diperbarui: '.$admin->name,'body'=>'Diubah oleh '.$current->name.'; role: '.$admin->role,'url'=>'/admin/admins'],'super');
        return redirect('/admin/admins')->with('status', 'Admin berhasil diperbarui.');
    }

    public function activateAdmin(AdminProfile $admin): RedirectResponse
    {
        $this->authorizeSatria();
        $admin->update(['is_active' => true]);
        AdminNotificationService::notify(['type'=>'admin','title'=>'Admin diaktifkan: '.$admin->name,'body'=>'Diubah oleh '.AdminProfile::current()->name,'url'=>'/admin/admins'],'super');

        return back()->with('status', 'Admin berhasil diaktifkan.');
    }

    public function deactivateAdmin(AdminProfile $admin): RedirectResponse
    {
        $this->authorizeSatria();

        if ($admin->isSatria()) {
            return back()->withErrors(['admin' => 'Akun Super Admin tidak boleh dinonaktifkan.']);
        }

        $admin->update(['is_active' => false]);
        AdminNotificationService::notify(['type'=>'admin','title'=>'Admin dinonaktifkan: '.$admin->name,'body'=>'Diubah oleh '.AdminProfile::current()->name,'url'=>'/admin/admins'],'super');

        return back()->with('status', 'Admin berhasil dinonaktifkan.');
    }

    public function destroyAdmin(AdminProfile $admin): RedirectResponse
    {
        $this->authorizeSatria();

        if ($admin->isSatria() || $admin->id === AdminProfile::current()->id) {
            return back()->withErrors(['admin' => 'Akun ini tidak boleh dihapus.']);
        }

        if ($admin->photo_path) {
            Storage::disk('public')->delete($admin->photo_path);
        }

        $name = $admin->name; $admin->delete();
        AdminNotificationService::notify(['type'=>'admin','title'=>'Admin dihapus: '.$name,'body'=>'Dihapus oleh '.AdminProfile::current()->name,'url'=>'/admin/admins'],'super');

        return back()->with('status', 'Admin berhasil dihapus.');
    }

    public function inbox(): View
    {
        $unreadMessagesCount = ContactMessage::query()
            ->whereNull('read_at')
            ->count();
        $messages = ContactMessage::query()
            ->latest()
            ->get();

        $unreadMessagesCount = $messages->whereNull('read_at')->count();
        $unrepliedMessagesCount = $messages->whereNull('replied_at')->count();

        ContactMessage::whereNull('read_at')->update(['read_at' => now()]);

        return view('admin.inbox', compact('messages', 'unreadMessagesCount', 'unrepliedMessagesCount'));
    }

    public function markAsReplied(ContactMessage $contactMessage): \Illuminate\Http\RedirectResponse
    {
        $contactMessage->update(['replied_at' => now()]);
        return redirect()->back()->with('status', 'Pesan berhasil ditandai sebagai sudah diproses.');
    }

    public function messageNotifications(): JsonResponse
    {
        $unreadCount = ContactMessage::query()
            ->whereNull('read_at')
            ->count();

        $messages = ContactMessage::query()
            ->whereNull('read_at')
            ->latest('updated_at')
            ->limit(5)
            ->get()
            ->map(fn (ContactMessage $message) => [
                'id' => $message->id,
                'name' => $message->name,
                'company' => $message->company,
                'message' => $message->message ?: 'Pengunjung memulai chat dengan MIRA.',
                'source' => strtoupper($message->source ?: 'mira'),
                'time' => optional($message->updated_at)->format('H:i'),
            ]);

        return response()->json([
            'unread_count' => $unreadCount,
            'messages' => $messages,
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->session()->forget(['admin_authenticated', 'admin_id', 'admin_username']);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/portal')->with('status', 'Admin berhasil logout.');
    }

    private function authorizeSatria(): void
    {
        abort_unless(AdminProfile::current()->canManageAdmins(), 403, 'Hanya admin Satria yang bisa mengakses aksi ini.');
    }

    private function validateAdminPayload(Request $request): array
    {
        $data = $request->validate([
            'username' => ['required', 'string', 'max:80', 'alpha_dash', Rule::unique('admin_profiles', 'username')],
            'name' => ['required', 'string', 'max:255'],
            'role' => ['required', 'string', 'max:255'],
            'whatsapp_phone' => ['nullable', 'string', 'max:50'],
            'password' => ['nullable', 'required_without:pin', 'string', 'min:4', 'confirmed'],
            'pin' => ['nullable', 'required_without:password', 'string', 'min:4'],
        ]);

        $data['pin'] = $data['pin'] ?? $data['password'];

        return $data;
    }
}
