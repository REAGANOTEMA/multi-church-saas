<?php

namespace Tests\Feature;

use App\Http\Controllers\DashboardController;
use App\Models\Church;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class RoleWorkspaceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_dashboard_is_tailored_to_the_users_role(): void
    {
        $church = Church::create([
            'name' => 'Role Focus Test Church',
            'slug' => 'role-focus-test-'.Str::lower(Str::random(6)),
            'email' => 'role-focus-test@kingdomconnect.test',
            'status' => 'approved',
            'currency' => 'UGX',
            'locale' => 'en',
            'timezone' => 'Africa/Kampala',
        ]);

        $role = Role::firstOrCreate(
            ['slug' => 'member', 'church_id' => $church->id],
            ['name' => 'Member']
        );

        $user = User::create([
            'name' => 'Role Focus Member',
            'email' => 'role-focus-member@kingdomconnect.test',
            'password' => 'MemberPass123#',
            'church_id' => $church->id,
            'status' => 'active',
            'email_verified_at' => now(),
        ]);

        DB::table('user_roles')->insert([
            'user_id' => $user->id,
            'role_id' => $role->id,
            'church_id' => $church->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('Stay connected to your church family.');
        $response->assertSee('Member');

        $this->actingAs($user)->get(route('notifications.index'))->assertOk();
        $this->get(route('public-site.index'))->assertOk();
    }

    public function test_every_role_focus_action_has_a_named_route(): void
    {
        $focus = (new \ReflectionClass(DashboardController::class))->getConstant('ROLE_FOCUS');

        $this->assertNotEmpty($focus);

        foreach ($focus as $slug => $definition) {
            $this->assertNotEmpty($definition['title'], $slug.' has no title.');
            $this->assertNotEmpty($definition['actions'], $slug.' has no actions.');

            foreach ($definition['actions'] as $route) {
                $this->assertTrue(Route::has($route), $route.' is missing for '.$slug.'.');
            }
        }
    }
}
