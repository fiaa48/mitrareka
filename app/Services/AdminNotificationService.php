<?php
namespace App\Services;
use App\Models\AdminNotification;
use App\Models\AdminProfile;
class AdminNotificationService {
    public static function notify(array $attributes, string $audience = 'all'): void {
        $admins = AdminProfile::query()->where('is_active', true)->when($audience === 'super', fn ($q) => $q->where('is_super_admin', true))->get();
        foreach ($admins as $admin) AdminNotification::create($attributes + ['admin_profile_id' => $admin->id]);
    }
}
