<?php

namespace App\Services;

use App\Models\AuditLog;
use App\Models\Branch;
use App\Models\Church;
use App\Models\Member;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;

class ChurchRegistrationService
{
    public function register(array $data, ?User $actor = null): array
    {
        return DB::transaction(function () use ($data, $actor): array {
            $slug = $this->uniqueSlug($data['church_name']);
            $plan = Plan::where('slug', $data['plan'] ?? 'starter')->where('is_active', true)->first()
                ?? Plan::where('is_active', true)->orderBy('sort_order')->first();

            $church = Church::create([
                'name' => $data['church_name'],
                'slug' => $slug,
                'legal_name' => $data['legal_name'] ?? null,
                'email' => $data['email'],
                'phone' => $data['phone'] ?? null,
                'country' => $data['country'] ?? 'Uganda',
                'city' => $data['city'] ?? null,
                'timezone' => $data['timezone'] ?? 'Africa/Kampala',
                'currency' => $data['currency'] ?? 'UGX',
                'status' => 'pending',
                'created_by' => $actor?->id,
            ]);

            $owner = User::create([
                'church_id' => $church->id,
                'name' => $data['admin_name'],
                'email' => $data['admin_email'],
                'phone' => $data['phone'] ?? null,
                'password' => $data['password'],
                'status' => 'active',
                'timezone' => $data['timezone'] ?? 'Africa/Kampala',
            ]);

            $subscription = app(TenantContext::class)->forChurch($church, function () use ($church, $owner, $data, $actor, $plan, $slug): ?Subscription {
                Member::create([
                    'church_id' => $church->id,
                    'user_id' => $owner->id,
                    'first_name' => $this->firstName($data['admin_name']),
                    'last_name' => $this->lastName($data['admin_name']),
                    'email' => $owner->email,
                    'phone' => $owner->phone,
                    'membership_status' => 'active',
                    'joined_at' => now()->toDateString(),
                    'consent_profile' => true,
                ]);

                Branch::create([
                    'church_id' => $church->id,
                    'name' => 'Main Campus',
                    'address' => $data['address'] ?? null,
                    'phone' => $data['phone'] ?? null,
                    'is_main' => true,
                ]);

                app(ChurchSetupService::class)->setup($church);
                $owner->assignRole('senior_pastor');
                $owner->assignRole('church_admin');

                $created = null;
                if ($plan) {
                    $created = Subscription::create([
                        'church_id' => $church->id,
                        'plan_id' => $plan->id,
                        'billing_cycle' => 'monthly',
                        'status' => 'trial',
                        'starts_at' => now(),
                        'ends_at' => now()->addDays(14),
                        'grace_until' => now()->addDays(17),
                        'created_by' => $actor?->id ?? $owner->id,
                    ]);
                }

                AuditLog::create([
                    'church_id' => $church->id,
                    'user_id' => $actor?->id ?? $owner->id,
                    'action' => 'church.registered',
                    'subject_type' => Church::class,
                    'subject_id' => $church->id,
                    'after_state' => json_encode(['slug' => $slug, 'plan' => $plan?->slug]),
                    'created_at' => now(),
                ]);

                return $created;
            });

            return ['church' => $church, 'user' => $owner, 'subscription' => $subscription];
        });
    }

    protected function uniqueSlug(string $name): string
    {
        $base = Str::slug($name) ?: 'church';
        $slug = $base;
        $counter = 2;

        while (Church::withTrashed()->where('slug', $slug)->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }

    protected function firstName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];

        return $parts[0] ?? $name;
    }

    protected function lastName(string $name): string
    {
        $parts = preg_split('/\s+/', trim($name)) ?: [];
        array_shift($parts);

        return $parts ? implode(' ', $parts) : '-';
    }
}
