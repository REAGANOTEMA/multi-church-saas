<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::disableForeignKeyConstraints();

        foreach (['system.sql', 'website.sql'] as $file) {
            $sql = file_get_contents(base_path($file));
            foreach (explode(';', $sql) as $statement) {
                $statement = trim($statement);
                if ($statement !== '') {
                    DB::statement($statement);
                }
            }
        }

        Schema::enableForeignKeyConstraints();
    }

    public function down(): void
    {
        Schema::disableForeignKeyConstraints();

        $tables = [
            'guardian_consents', 'appointments', 'appointment_slots', 'prayer_requests', 'announcements',
            'message_reports', 'messages', 'conversation_participants', 'conversations',
            'digital_entitlements', 'order_items', 'orders', 'cart_items', 'carts', 'products',
            'bookstore_categories', 'project_updates', 'projects', 'volunteer_assignments',
            'volunteer_profiles', 'ministry_members', 'ministries', 'attendance_records', 'visitors',
            'event_registrations', 'events', 'live_chat_messages', 'live_services', 'reading_plan_days',
            'reading_plans', 'devotionals', 'bible_verses', 'sermons', 'sermon_series',
            'financial_approvals', 'budgets', 'journal_lines', 'journal_entries', 'chart_of_accounts',
            'payment_transactions', 'pledges', 'recurring_givings', 'giving_records', 'income_profiles',
            'pastors', 'family_members', 'members', 'failed_jobs', 'job_batches', 'jobs', 'cache_locks',
            'cache', 'sessions', 'password_reset_tokens', 'notification_preferences', 'notifications',
            'api_tokens', 'audit_logs', 'integrations', 'support_messages', 'support_tickets',
            'platform_announcements', 'platform_settings', 'payments', 'subscription_invoices',
            'subscriptions', 'plans', 'user_roles', 'role_permissions', 'permissions', 'roles',
            'users', 'branches', 'churches',
        ];

        foreach ($tables as $table) {
            Schema::dropIfExists($table);
        }

        Schema::enableForeignKeyConstraints();
    }
};
