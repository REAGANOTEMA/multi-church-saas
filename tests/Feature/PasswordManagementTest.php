<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordManagementTest extends TestCase
{
    use DatabaseTransactions;

    public function test_user_can_change_own_password(): void
    {
        $user = User::create([
            'name' => 'Password Test User',
            'email' => 'password-change-test@kingdomconnect.test',
            'password' => 'OldPass123#',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->get(route('settings.password'))->assertOk();

        $this->actingAs($user)->put(route('settings.password.update'), [
            'current_password' => 'OldPass123#',
            'password' => 'NewPass123#',
            'password_confirmation' => 'NewPass123#',
        ])->assertSessionHas('status', 'Password updated.');

        $this->assertTrue(Hash::check('NewPass123#', $user->fresh()->password));
    }

    public function test_user_cannot_change_password_with_wrong_current_password(): void
    {
        $user = User::create([
            'name' => 'Wrong Password Test User',
            'email' => 'password-wrong-test@kingdomconnect.test',
            'password' => 'OldPass123#',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($user)->put(route('settings.password.update'), [
            'current_password' => 'WrongPass123#',
            'password' => 'NewPass123#',
            'password_confirmation' => 'NewPass123#',
        ])->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('OldPass123#', $user->fresh()->password));
    }

    public function test_super_admin_can_reset_any_user_password(): void
    {
        $role = Role::firstOrCreate(
            ['slug' => 'super_admin', 'church_id' => null],
            ['name' => 'Super Admin', 'is_system' => true]
        );

        $admin = User::create([
            'name' => 'Password Test Admin',
            'email' => 'password-admin-test@kingdomconnect.test',
            'password' => 'AdminPass123#',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        DB::table('user_roles')->insert([
            'user_id' => $admin->id,
            'role_id' => $role->id,
            'church_id' => null,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertTrue($admin->hasRole('super_admin'));

        $target = User::create([
            'name' => 'Password Reset Target',
            'email' => 'password-reset-test@kingdomconnect.test',
            'password' => 'OldPass123#',
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.users'))->assertOk();

        $this->actingAs($admin)->put(route('admin.users.password.update', $target), [
            'password' => 'ResetPass123#',
            'password_confirmation' => 'ResetPass123#',
        ])->assertSessionHas('status');

        $this->assertTrue(Hash::check('ResetPass123#', $target->fresh()->password));
    }
}
