<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RolePermissionSeeder extends Seeder
{
    private const PERMISSIONS = [
        'members.view' => ['View member directory', 'Members'],
        'members.manage' => ['Manage members and imports', 'Members'],
        'giving.view' => ['View giving records', 'Giving'],
        'giving.manage' => ['Record and manage giving', 'Giving'],
        'finance.view' => ['View financial reports', 'Finance'],
        'finance.manage' => ['Manage accounting and approvals', 'Finance'],
        'sermons.view' => ['View sermons and Bible resources', 'Content'],
        'sermons.manage' => ['Publish sermons and teachings', 'Content'],
        'events.manage' => ['Manage events and attendance', 'Events'],
        'projects.manage' => ['Manage projects and fundraising', 'Projects'],
        'bookstore.manage' => ['Manage bookstore and orders', 'Bookstore'],
        'fellowship.manage' => ['Moderate fellowship posts', 'Fellowship'],
        'messages.view' => ['Use private messaging', 'Communication'],
        'pastoral.manage' => ['Manage pastoral requests and appointments', 'Pastoral'],
        'ministries.manage' => ['Manage ministries and volunteers', 'Ministries'],
        'notifications.manage' => ['Send church notifications', 'Communication'],
        'settings.manage' => ['Manage church settings', 'Settings'],
        'reports.view' => ['View church reports', 'Reports'],
        'subscriptions.manage' => ['Manage subscription and billing', 'Billing'],
        'platform.manage' => ['Manage the platform', 'Platform'],
        'support.manage' => ['Manage support requests', 'Platform'],
    ];

    public const ROLES = [
        'super_admin' => ['*'],
        'senior_pastor' => ['members.view', 'members.manage', 'giving.view', 'finance.view', 'sermons.view', 'sermons.manage', 'events.manage', 'projects.manage', 'fellowship.manage', 'messages.view', 'pastoral.manage', 'ministries.manage', 'notifications.manage', 'settings.manage', 'reports.view', 'subscriptions.manage', 'bookstore.manage'],
        'associate_pastor' => ['members.view', 'giving.view', 'sermons.view', 'sermons.manage', 'events.manage', 'fellowship.manage', 'messages.view', 'pastoral.manage', 'ministries.manage', 'reports.view'],
        'pastor' => ['members.view', 'giving.view', 'sermons.view', 'sermons.manage', 'fellowship.manage', 'messages.view', 'pastoral.manage', 'ministries.manage', 'reports.view'],
        'church_admin' => ['members.view', 'members.manage', 'giving.view', 'giving.manage', 'finance.view', 'sermons.view', 'events.manage', 'projects.manage', 'bookstore.manage', 'fellowship.manage', 'messages.view', 'ministries.manage', 'notifications.manage', 'settings.manage', 'reports.view', 'subscriptions.manage'],
        'church_secretary' => ['members.view', 'members.manage', 'events.manage', 'sermons.view', 'reports.view', 'notifications.manage'],
        'finance_director' => ['members.view', 'giving.view', 'giving.manage', 'finance.view', 'finance.manage', 'projects.manage', 'reports.view'],
        'treasurer' => ['giving.view', 'giving.manage', 'finance.view', 'finance.manage', 'reports.view'],
        'accountant' => ['giving.view', 'finance.view', 'finance.manage', 'reports.view'],
        'auditor' => ['giving.view', 'finance.view', 'reports.view'],
        'membership_officer' => ['members.view', 'members.manage', 'reports.view'],
        'ministry_leader' => ['members.view', 'sermons.view', 'events.manage', 'ministries.manage', 'fellowship.manage', 'messages.view', 'reports.view'],
        'department_leader' => ['members.view', 'events.manage', 'ministries.manage', 'fellowship.manage', 'messages.view'],
        'media_team' => ['sermons.view', 'sermons.manage', 'events.manage', 'fellowship.manage', 'notifications.manage'],
        'worship_team' => ['sermons.view', 'events.manage', 'ministries.manage', 'fellowship.manage'],
        'youth_leader' => ['members.view', 'events.manage', 'ministries.manage', 'fellowship.manage', 'messages.view'],
        'childrens_leader' => ['members.view', 'events.manage', 'ministries.manage', 'fellowship.manage'],
        'volunteer' => ['members.view', 'fellowship.manage', 'messages.view'],
        'member' => ['members.view', 'sermons.view', 'fellowship.manage', 'messages.view'],
        'visitor' => ['sermons.view', 'fellowship.manage'],
        'donor' => ['fellowship.manage'],
    ];

    public function run(): void
    {
        foreach (self::PERMISSIONS as $slug => [$name, $module]) {
            Permission::firstOrCreate(['slug' => $slug], ['name' => $name, 'module' => $module]);
        }

        foreach (self::ROLES as $slug => $permissions) {
            $role = Role::firstOrCreate(
                ['slug' => $slug, 'church_id' => null],
                ['name' => str_replace('_', ' ', ucfirst($slug)), 'is_system' => true],
            );

            $permissionIds = in_array('*', $permissions, true)
                ? Permission::pluck('id')->all()
                : Permission::whereIn('slug', $permissions)->pluck('id')->all();

            DB::table('role_permissions')->where('role_id', $role->id)->delete();
            foreach ($permissionIds as $permissionId) {
                DB::table('role_permissions')->insertOrIgnore([
                    'role_id' => $role->id,
                    'permission_id' => $permissionId,
                ]);
            }
        }
    }
}
