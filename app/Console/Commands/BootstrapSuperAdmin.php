<?php

namespace App\Console\Commands;

use App\Models\Role;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class BootstrapSuperAdmin extends Command
{
    protected $signature = 'bootstrap:super-admin {--email=} {--name=} {--password=}';

    protected $description = 'Create or update a global super administrator';

    public function handle(): int
    {
        $email = $this->option('email');
        $name = $this->option('name');
        $password = $this->option('password') ?: $this->secret('Password');

        Validator::make(
            [
                'email' => $email,
                'name' => $name,
                'password' => $password,
            ],
            [
                'email' => ['required', 'email', 'max:191'],
                'name' => ['required', 'string', 'max:191'],
                'password' => ['required', 'string', 'min:8', 'max:255'],
            ]
        )->validate();

        $role = Role::firstOrCreate(
            ['slug' => 'super_admin', 'church_id' => null],
            ['name' => 'Super Admin', 'is_system' => true]
        );

        $user = User::withTrashed()->firstOrNew(['email' => $email]);

        if ($user->exists && $user->church_id !== null) {
            $this->components->error('Refusing to convert an existing church user into a super admin.');
            return self::FAILURE;
        }

        $user->fill([
            'name' => $name,
            'church_id' => null,
            'password' => Hash::make($password),
            'status' => 'active',
        ]);
        $user->save();

        if ($user->trashed()) {
            $user->restore();
        }

        if (! $user->email_verified_at) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        $assignments = DB::table('user_roles')
            ->where('user_id', $user->id)
            ->where('role_id', $role->id)
            ->whereNull('church_id')
            ->orderBy('id')
            ->get();

        if ($assignments->isEmpty()) {
            DB::table('user_roles')->insert([
                'user_id' => $user->id,
                'role_id' => $role->id,
                'church_id' => null,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        } else {
            $keep = $assignments->shift();
            DB::table('user_roles')->where('id', $keep->id)->update(['updated_at' => now()]);

            if ($assignments->isNotEmpty()) {
                DB::table('user_roles')->whereIn('id', $assignments->pluck('id')->all())->delete();
            }
        }

        $this->components->info('Super admin ready: '.$user->email);

        return self::SUCCESS;
    }
}
