<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Artisan;

class SuperAdminSeeder extends Seeder
{
    public function run(): void
    {
        $email = env('SUPER_ADMIN_EMAIL');
        $name = env('SUPER_ADMIN_NAME');
        $password = env('SUPER_ADMIN_PASSWORD');

        if (! $email || ! $name || ! $password) {
            return;
        }

        Artisan::call('bootstrap:super-admin', [
            '--email' => $email,
            '--name' => $name,
            '--password' => $password,
        ]);
    }
}
