<?php

namespace Database\Seeders;

use App\Models\Plan;
use Illuminate\Database\Seeder;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'slug' => 'starter',
                'name' => 'Starter',
                'description' => 'For small congregations establishing a digital home: membership, basic giving, sermons and announcements.',
                'monthly_price' => 25000,
                'quarterly_price' => 70000,
                'annual_price' => 250000,
                'currency' => 'UGX',
                'max_members' => 250,
                'max_branches' => 1,
                'max_ministries' => 5,
                'max_storage_mb' => 500,
                'features' => ['members', 'basic_giving', 'sermons', 'announcements', 'events', 'public_profile'],
                'sort_order' => 1,
            ],
            [
                'slug' => 'growth',
                'name' => 'Growth',
                'description' => 'For growing churches: full membership, giving and donations, ministries, events, fellowship and financial reporting.',
                'monthly_price' => 60000,
                'quarterly_price' => 165000,
                'annual_price' => 600000,
                'currency' => 'UGX',
                'max_members' => 2000,
                'max_branches' => 3,
                'max_ministries' => 25,
                'max_storage_mb' => 5000,
                'features' => ['members', 'giving', 'donations', 'ministries', 'events', 'fellowship', 'messaging', 'bookstore', 'reports', 'custom_branding'],
                'sort_order' => 2,
            ],
            [
                'slug' => 'premium',
                'name' => 'Premium',
                'description' => 'Advanced ministry operations: live worship, bookstore, advanced analytics, departments and dedicated support.',
                'monthly_price' => 120000,
                'quarterly_price' => 330000,
                'annual_price' => 1200000,
                'currency' => 'UGX',
                'max_members' => 10000,
                'max_branches' => 10,
                'max_ministries' => 100,
                'max_storage_mb' => 25000,
                'features' => ['members', 'giving', 'donations', 'ministries', 'events', 'fellowship', 'messaging', 'bookstore', 'reports', 'live_streaming', 'custom_branding', 'advanced_analytics', 'digital_resources'],
                'sort_order' => 3,
            ],
            [
                'slug' => 'enterprise',
                'name' => 'Enterprise',
                'description' => 'For large ministries and multi-branch organisations with advanced permissions, integrations and support.',
                'monthly_price' => 300000,
                'quarterly_price' => 825000,
                'annual_price' => 3000000,
                'currency' => 'UGX',
                'max_members' => 0,
                'max_branches' => 0,
                'max_ministries' => 0,
                'max_storage_mb' => 100000,
                'features' => ['*', 'multi_branch', 'advanced_permissions', 'integrations', 'dedicated_support', 'custom_domain'],
                'sort_order' => 4,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(['slug' => $plan['slug']], $plan);
        }
    }
}
