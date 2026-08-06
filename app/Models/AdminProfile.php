<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AdminProfile extends Model
{
    public const MAX_ADMINS = 5;
    public const SPECIAL_USERNAME = 'satria';

    protected $fillable = [
        'username',
        'name',
        'email',
        'role',
        'is_super_admin',
        'photo_path',
        'whatsapp_phone',
        'instagram_url',
        'tiktok_url',
        'bank_relation',
        'addresses',
        'password_hash',
        'is_active',
        'notification_sound_enabled',
    ];

    protected $hidden = [
        'password_hash',
    ];

    protected $casts = [
        'addresses' => 'array',
        'is_active' => 'boolean',
        'is_super_admin' => 'boolean',
        'notification_sound_enabled' => 'boolean',
    ];

    public static function current(): self
    {
        if (! Schema::hasTable('admin_profiles')) {
            return new self(self::defaultContactData());
        }

        if (session()->has('admin_id')) {
            $admin = self::query()->find(session('admin_id'));

            if ($admin) {
                return $admin;
            }
        }

        $defaults = self::defaultContactData();

        if (Schema::hasColumn('admin_profiles', 'username')) {
            $defaults += [
                'username' => config('admin.username', 'admin'),
            ];
        }

        if (Schema::hasColumn('admin_profiles', 'whatsapp_phone')) {
            $defaults += [
                'whatsapp_phone' => config('mireka.company.phone', '+62 821 1555 2333'),
                'instagram_url' => 'https://instagram.com/mitrarekainfrastruktur',
                'tiktok_url' => 'https://tiktok.com/@mitrarekainfrastruktur',
            ];
        }

        if (Schema::hasColumn('admin_profiles', 'password_hash')) {
            $defaults['password_hash'] = Hash::make(config('admin.password', 'admin123'));
        }

        return self::query()->firstOrCreate([], $defaults);
    }

    public static function companyContact(): self
    {
        if (! Schema::hasTable('admin_profiles')) {
            return new self(self::defaultContactData());
        }

        if (Schema::hasColumn('admin_profiles', 'is_super_admin')) {
            return self::query()
                ->where('is_super_admin', true)
                ->first() ?? self::current();
        }

        if (! Schema::hasColumn('admin_profiles', 'username')) {
            return new self(self::defaultContactData());
        }

        return self::query()
            ->whereRaw('LOWER(username) = ?', [self::SPECIAL_USERNAME])
            ->first() ?? self::current();
    }

    public function isSatria(): bool
    {
        if (Schema::hasColumn('admin_profiles', 'is_super_admin')) {
            return (bool) $this->is_super_admin;
        }

        // fallback untuk kompatibilitas lama
        return strtolower((string) $this->username) === self::SPECIAL_USERNAME
            || strtolower((string) $this->name) === self::SPECIAL_USERNAME;
    }

    public function canManageAdmins(): bool
    {
        return $this->isSatria();
    }

    public function setPassword(string $password): void
    {
        $this->password_hash = Hash::make($password);
    }

    public function passwordMatches(string $password): bool
    {
        if ($this->password_hash) {
            return Hash::check($password, $this->password_hash);
        }

        return hash_equals(config('admin.password'), $password);
    }

    public function photoUrl(): ?string
    {
        return $this->photo_path ? asset('storage/' . $this->photo_path) : null;
    }

    public function loginUsername(): string
    {
        return $this->username ?: config('admin.username', 'admin');
    }

    public function whatsappPhone(): string
    {
        return $this->whatsapp_phone ?: config('mireka.company.phone', '+62 821 1555 2333');
    }

    public function contactEmail(): string
    {
        return $this->email ?: config('mireka.company.email');
    }

    public function bankRelation(): string
    {
        return $this->bank_relation ?: config('mireka.company.bank');
    }

    public function contactAddresses(): array
    {
        $addresses = collect($this->addresses ?: [])
            ->map(fn ($address) => [
                'label' => trim((string) ($address['label'] ?? 'Alamat Kantor')),
                'address' => trim((string) ($address['address'] ?? '')),
            ])
            ->filter(fn ($address) => $address['address'] !== '')
            ->values()
            ->all();

        return $addresses ?: [[
            'label' => 'Alamat Kantor',
            'address' => config('mireka.company.address'),
        ]];
    }

    public function primaryAddress(): string
    {
        return $this->contactAddresses()[0]['address'];
    }

    public function whatsappNumber(): string
    {
        $number = preg_replace('/\D+/', '', $this->whatsappPhone()) ?: '6282115552333';

        if (str_starts_with($number, '0')) {
            return '62' . substr($number, 1);
        }

        return $number;
    }

    public function whatsappUrl(?string $text = null): string
    {
        $url = 'https://wa.me/' . $this->whatsappNumber();

        return $text ? $url . '?text=' . urlencode($text) : $url;
    }

    public function instagramUrl(): string
    {
        return $this->socialUrl($this->instagram_url, 'https://instagram.com/');
    }

    public function tiktokUrl(): string
    {
        return $this->socialUrl($this->tiktok_url, 'https://tiktok.com/@');
    }

    private function socialUrl(?string $value, string $baseUrl): string
    {
        $value = trim((string) $value);

        if ($value === '') {
            return $baseUrl === 'https://instagram.com/'
                ? 'https://instagram.com/mitrarekainfrastruktur'
                : 'https://tiktok.com/@mitrarekainfrastruktur';
        }

        if (str_starts_with($value, 'http://') || str_starts_with($value, 'https://')) {
            return $value;
        }

        return $baseUrl . ltrim($value, '@/');
    }

    private static function defaultContactData(): array
    {
        return [
            'username' => config('admin.username', 'admin'),
            'name' => 'Admin Mitra Reka',
            'email' => config('mireka.company.email', 'admin@mitrareka.test'),
            'role' => 'Super Admin',
            'whatsapp_phone' => config('mireka.company.phone', '+62 821 1555 2333'),
            'instagram_url' => 'https://instagram.com/mitrarekainfrastruktur',
            'tiktok_url' => 'https://tiktok.com/@mitrarekainfrastruktur',
            'bank_relation' => config('mireka.company.bank'),
            'addresses' => [
                [
                    'label' => 'Alamat Kantor',
                    'address' => config('mireka.company.address'),
                ],
            ],
            'is_active' => true,
        ];
    }
}
