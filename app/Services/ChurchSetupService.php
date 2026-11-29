<?php

namespace App\Services;

use App\Models\ChartOfAccount;
use App\Models\Church;
use App\Models\Role;
use App\Support\TenantContext;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Support\Facades\DB;

class ChurchSetupService
{
    private const ACCOUNTS = [
        ['1000', 'Tithes', 'income'],
        ['1010', 'Offerings', 'income'],
        ['1020', 'Donations', 'income'],
        ['1030', 'Project contributions', 'income'],
        ['1040', 'Bookstore sales', 'income'],
        ['1100', 'Other income', 'income'],
        ['2000', 'Bank account', 'asset'],
        ['2100', 'Cash on hand', 'asset'],
        ['2200', 'Mobile money wallet', 'asset'],
        ['3000', 'Accounts payable', 'liability'],
        ['4000', 'Church fund', 'equity'],
        ['5000', 'Ministry expenses', 'expense'],
        ['5100', 'Building and maintenance', 'expense'],
        ['5200', 'Missions and outreach', 'expense'],
        ['5300', 'Administration', 'expense'],
        ['5400', 'Bookstore cost of sales', 'expense'],
    ];

    public function setup(Church $church): void
    {
        app(TenantContext::class)->forChurch($church, function () use ($church): void {
            DB::transaction(function () use ($church): void {
                foreach (self::ACCOUNTS as [$code, $name, $type]) {
                    ChartOfAccount::firstOrCreate(
                        ['church_id' => $church->id, 'code' => $code],
                        ['name' => $name, 'account_type' => $type, 'is_active' => true],
                    );
                }

                foreach (array_keys(RolePermissionSeeder::ROLES) as $slug) {
                    if ($slug === 'super_admin') {
                        continue;
                    }

                    $template = Role::where('slug', $slug)->whereNull('church_id')->first();
                    if (! $template) {
                        continue;
                    }

                    $role = Role::firstOrCreate(
                        ['church_id' => $church->id, 'slug' => $slug],
                        ['name' => $template->name, 'is_system' => true],
                    );

                    $permissionIds = DB::table('role_permissions')->where('role_id', $template->id)->pluck('permission_id');
                    DB::table('role_permissions')->where('role_id', $role->id)->delete();
                    foreach ($permissionIds as $permissionId) {
                        DB::table('role_permissions')->insertOrIgnore([
                            'role_id' => $role->id,
                            'permission_id' => $permissionId,
                        ]);
                    }
                }
            });
        });
    }
}
