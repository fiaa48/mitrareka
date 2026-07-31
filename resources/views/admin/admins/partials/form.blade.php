<label class="grid gap-2 text-sm font-bold">
    Nama
    <input name="name" value="{{ old('name', $admin?->name) }}" required class="rounded-lg border border-black/10 px-4 py-3">
</label>
<label class="grid gap-2 text-sm font-bold">
    No. WhatsApp
    <input name="whatsapp_phone" value="{{ old('whatsapp_phone', $admin?->whatsapp_phone) }}" class="rounded-lg border border-black/10 px-4 py-3" placeholder="+62...">
</label>
<label class="grid gap-2 text-sm font-bold">
    Username
    <input name="username" value="{{ old('username', $admin?->loginUsername()) }}" required class="rounded-lg border border-black/10 px-4 py-3">
</label>
<label class="grid gap-2 text-sm font-bold">
    Role
    <input name="role" value="{{ old('role', $admin?->role ?? 'Admin') }}" required class="rounded-lg border border-black/10 px-4 py-3">
</label>
<label class="grid gap-2 text-sm font-bold">
    Password {{ $requirePassword ? '' : 'Baru (opsional)' }}
    <input type="password" name="password" {{ $requirePassword ? 'required' : '' }} class="rounded-lg border border-black/10 px-4 py-3">
</label>
<label class="grid gap-2 text-sm font-bold">
    Konfirmasi Password
    <input type="password" name="password_confirmation" {{ $requirePassword ? 'required' : '' }} class="rounded-lg border border-black/10 px-4 py-3">
</label>
