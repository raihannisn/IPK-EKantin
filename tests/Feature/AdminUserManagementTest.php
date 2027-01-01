<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_edit_user_identity_role_and_optional_password(): void
    {
        $adminRole = $this->createRole('Admin', 'admin');
        $buyerRole = $this->createRole('Pembeli', 'pembeli');
        $cashierRole = $this->createRole('Kasir', 'kasir');
        $admin = $this->createUser($adminRole, 'admin_user_edit');
        $user = $this->createUser($buyerRole, 'buyer_user_edit');
        $originalPassword = $user->password;

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Nama Baru',
                'username' => $user->username,
                'email' => $user->email,
                'role_id' => $cashierRole->id,
            ])
            ->assertRedirect(route('admin.users.index'))
            ->assertSessionHas('success', 'Data pengguna "Nama Baru" berhasil diperbarui.');

        $user->refresh();
        $this->assertSame('Nama Baru', $user->name);
        $this->assertSame($cashierRole->id, $user->role_id);
        $this->assertSame($originalPassword, $user->password);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => 'Nama Baru',
                'username' => $user->username,
                'email' => $user->email,
                'role_id' => $cashierRole->id,
                'password' => 'password-baru-123',
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertTrue(Hash::check('password-baru-123', $user->fresh()->password));
    }

    public function test_duplicate_username_and_email_are_rejected_when_editing_user(): void
    {
        $adminRole = $this->createRole('Admin', 'admin');
        $buyerRole = $this->createRole('Pembeli', 'pembeli');
        $admin = $this->createUser($adminRole, 'admin_unique_edit');
        $user = $this->createUser($buyerRole, 'buyer_unique_edit');
        $otherUser = $this->createUser($buyerRole, 'other_unique_edit');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'username' => $otherUser->username,
                'email' => $user->email,
                'role_id' => $buyerRole->id,
            ])
            ->assertSessionHasErrors('username');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $user), [
                'name' => $user->name,
                'username' => $user->username,
                'email' => $otherUser->email,
                'role_id' => $buyerRole->id,
            ])
            ->assertSessionHasErrors('email');

        $this->assertSame($user->name, $user->fresh()->name);
    }

    public function test_admin_cannot_demote_or_deactivate_their_own_account(): void
    {
        $adminRole = $this->createRole('Admin', 'admin');
        $buyerRole = $this->createRole('Pembeli', 'pembeli');
        $admin = $this->createUser($adminRole, 'admin_self_edit');

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => 'Jangan Berubah',
                'username' => $admin->username,
                'email' => $admin->email,
                'role_id' => $buyerRole->id,
                'is_active' => '0',
            ])
            ->assertSessionHasErrors(['role_id', 'is_active']);

        $this->assertSame($adminRole->id, $admin->fresh()->role_id);
        $this->assertTrue($admin->fresh()->is_active);
        $this->assertSame('Admin Self Edit', $admin->fresh()->name);

        $this->actingAs($admin)
            ->patch(route('admin.users.toggle', $admin))
            ->assertSessionHasErrors('user');

        $this->assertTrue($admin->fresh()->is_active);

        $this->actingAs($admin)
            ->put(route('admin.users.update', $admin), [
                'name' => 'Admin Tetap',
                'username' => $admin->username,
                'email' => $admin->email,
                'role_id' => $adminRole->id,
            ])
            ->assertRedirect(route('admin.users.index'));

        $this->assertSame('Admin Tetap', $admin->fresh()->name);
    }

    public function test_admin_user_page_offers_edit_form_and_omits_self_deactivation_action(): void
    {
        $adminRole = $this->createRole('Admin', 'admin');
        $admin = $this->createUser($adminRole, 'admin_user_view');

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertOk()
            ->assertSee('Edit Pengguna')
            ->assertSee('Ubah Password (opsional)')
            ->assertSee('editUser(this)', false)
            ->assertDontSee('Nonaktifkan');
    }

    public function test_non_admin_cannot_open_or_submit_admin_user_edit(): void
    {
        $adminRole = $this->createRole('Admin', 'admin');
        $buyerRole = $this->createRole('Pembeli', 'pembeli');
        $admin = $this->createUser($adminRole, 'admin_edit_guard');
        $buyer = $this->createUser($buyerRole, 'buyer_edit_guard');

        $this->actingAs($buyer)
            ->get(route('admin.users.index'))
            ->assertForbidden();

        $this->actingAs($buyer)
            ->put(route('admin.users.update', $admin), [
                'name' => 'Tidak Diizinkan',
                'username' => $admin->username,
                'email' => $admin->email,
                'role_id' => $adminRole->id,
            ])
            ->assertForbidden();

        $this->assertSame('Admin Edit Guard', $admin->fresh()->name);
    }

    private function createRole(string $name, string $slug): Role
    {
        return Role::create(['name' => $name, 'slug' => $slug]);
    }

    private function createUser(Role $role, string $username): User
    {
        return User::create([
            'role_id' => $role->id,
            'name' => str_replace('_', ' ', ucwords($username, '_')),
            'username' => $username,
            'email' => "{$username}@example.com",
            'password' => 'password-asli-123',
            'is_active' => true,
        ]);
    }
}
