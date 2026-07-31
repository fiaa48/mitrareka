<?php

namespace Tests\Feature;

use App\Models\AdminProfile;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_satria_can_create_admin_until_maximum_five_accounts(): void
    {
        $satria = AdminProfile::query()->whereRaw('LOWER(username) = ?', ['satria'])->firstOrFail();
        $this->assertSame('Super Admin', $satria->role);

        $remainingSlots = AdminProfile::MAX_ADMINS - AdminProfile::query()->count();

        for ($i = 1; $i <= $remainingSlots; $i++) {
            $this->withSession([
                'admin_authenticated' => true,
                'admin_id' => $satria->id,
            ])->post('/admin/admins', [
                'username' => 'admin' . $i,
                'name' => 'Admin ' . $i,
                'role' => 'Admin',
                'whatsapp_phone' => '08123' . $i,
                'password' => 'secret123',
                'password_confirmation' => 'secret123',
            ])->assertRedirect('/admin/admins');
        }

        $this->assertSame(5, AdminProfile::query()->count());

        $this->withSession([
            'admin_authenticated' => true,
            'admin_id' => $satria->id,
        ])->post('/admin/admins', [
            'username' => 'admin5',
            'name' => 'Admin 5',
            'role' => 'Admin',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertSessionHasErrors('admins');

        $this->assertSame(5, AdminProfile::query()->count());
    }

    public function test_non_satria_cannot_create_deactivate_or_delete_admins(): void
    {
        $admin = $this->admin('budi');
        $target = $this->admin('target');

        $session = [
            'admin_authenticated' => true,
            'admin_id' => $admin->id,
        ];

        $this->withSession($session)->post('/admin/admins', [
            'username' => 'newadmin',
            'name' => 'New Admin',
            'role' => 'Admin',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ])->assertForbidden();

        $this->withSession($session)
            ->patch('/admin/admins/' . $target->id . '/deactivate')
            ->assertForbidden();

        $this->withSession($session)
            ->delete('/admin/admins/' . $target->id)
            ->assertForbidden();
    }

    public function test_all_admins_can_edit_other_admins(): void
    {
        $admin = $this->admin('budi');
        $target = $this->admin('target');

        $this->withSession([
            'admin_authenticated' => true,
            'admin_id' => $admin->id,
        ])->put('/admin/admins/' . $target->id, [
            'username' => 'target-updated',
            'name' => 'Target Updated',
            'role' => 'Editor',
            'whatsapp_phone' => '0812999',
        ])->assertRedirect('/admin/admins');

        $this->assertDatabaseHas('admin_profiles', [
            'id' => $target->id,
            'username' => 'target-updated',
            'name' => 'Target Updated',
            'role' => 'Editor',
        ]);
    }

    private function admin(string $username): AdminProfile
    {
        $admin = new AdminProfile([
            'username' => $username,
            'name' => ucfirst($username),
            'email' => $username . '@example.test',
            'role' => $username === 'Satria' ? 'Satria' : 'Admin',
            'is_active' => true,
        ]);
        $admin->setPassword('secret123');
        $admin->save();

        return $admin;
    }
}
