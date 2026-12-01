<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('follow_ups')) {
            Schema::create('follow_ups', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
                $table->foreignId('visitor_id')->nullable()->constrained('visitors')->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
                $table->string('type', 100);
                $table->string('status', 30)->default('open');
                $table->timestamp('due_at')->nullable();
                $table->timestamp('completed_at')->nullable();
                $table->text('notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->softDeletes();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('pastoral_cases')) {
            Schema::create('pastoral_cases', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
                $table->foreignId('pastor_id')->nullable()->constrained('pastors')->nullOnDelete();
                $table->string('title');
                $table->string('case_type', 100);
                $table->string('status', 30)->default('open');
                $table->string('priority', 20)->default('normal');
                $table->timestamp('opened_at')->nullable();
                $table->timestamp('closed_at')->nullable();
                $table->text('summary')->nullable();
                $table->text('private_notes')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->softDeletes();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('service_roles')) {
            Schema::create('service_roles', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->string('name');
                $table->text('description')->nullable();
                $table->foreignId('ministry_id')->nullable()->constrained('ministries')->nullOnDelete();
                $table->boolean('is_active')->default(true);
                $table->softDeletes();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('spiritual_profiles')) {
            Schema::create('spiritual_profiles', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->date('salvation_date')->nullable();
                $table->string('baptism_status', 30)->nullable();
                $table->string('discipleship_stage', 100)->nullable();
                $table->json('spiritual_gifts')->nullable();
                $table->json('ministry_interests')->nullable();
                $table->text('care_notes')->nullable();
                $table->timestamp('last_reviewed_at')->nullable();
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->softDeletes();
                $table->timestamps();
                $table->unique(['church_id', 'member_id']);
            });
        }
        if (! Schema::hasTable('volunteer_shifts')) {
            Schema::create('volunteer_shifts', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('volunteer_id')->nullable()->constrained('volunteer_profiles')->nullOnDelete();
                $table->foreignId('service_role_id')->nullable()->constrained('service_roles')->nullOnDelete();
                $table->foreignId('event_id')->nullable()->constrained('events')->nullOnDelete();
                $table->foreignId('ministry_id')->nullable()->constrained('ministries')->nullOnDelete();
                $table->date('shift_date');
                $table->time('start_time')->nullable();
                $table->time('end_time')->nullable();
                $table->string('status', 30)->default('assigned');
                $table->text('notes')->nullable();
                $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
                $table->softDeletes();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('posts')) {
            Schema::create('posts', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('type', 40)->default('encouragement');
                $table->string('title')->nullable();
                $table->longText('body');
                $table->string('scripture_reference')->nullable();
                $table->string('media_path')->nullable();
                $table->string('media_caption')->nullable();
                $table->string('visibility', 20)->default('church');
                $table->string('status', 20)->default('published');
                $table->timestamp('published_at')->nullable();
                $table->timestamp('pinned_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
                $table->index(['church_id', 'status', 'published_at']);
            });
        }
        if (! Schema::hasTable('post_comments')) {
            Schema::create('post_comments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('post_comments')->nullOnDelete();
                $table->longText('body');
                $table->string('status', 20)->default('published');
                $table->timestamp('edited_at')->nullable();
                $table->softDeletes();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('post_reactions')) {
            Schema::create('post_reactions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('reaction', 30);
                $table->timestamps();
                $table->unique(['post_id', 'user_id']);
            });
        }
        if (! Schema::hasTable('post_bookmarks')) {
            Schema::create('post_bookmarks', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('post_id')->constrained('posts')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['post_id', 'user_id']);
            });
        }
        if (! Schema::hasTable('post_reports')) {
            Schema::create('post_reports', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('post_id')->nullable()->constrained('posts')->cascadeOnDelete();
                $table->foreignId('comment_id')->nullable()->constrained('post_comments')->cascadeOnDelete();
                $table->foreignId('reporter_id')->constrained('users')->cascadeOnDelete();
                $table->string('reason', 100);
                $table->text('details')->nullable();
                $table->string('status', 20)->default('open');
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('testimonies')) {
            Schema::create('testimonies', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('member_id')->nullable()->constrained('members')->nullOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('title');
                $table->longText('body');
                $table->string('scripture_reference')->nullable();
                $table->boolean('is_public')->default(false);
                $table->string('status', 20)->default('pending');
                $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('prayer_participations')) {
            Schema::create('prayer_participations', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('prayer_request_id')->constrained('prayer_requests')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->timestamps();
                $table->unique(['prayer_request_id', 'user_id']);
            });
        }
        if (! Schema::hasTable('bible_reading_progress')) {
            Schema::create('bible_reading_progress', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('plan_id')->nullable()->constrained('reading_plans')->cascadeOnDelete();
                $table->unsignedSmallInteger('day_number')->nullable();
                $table->date('completed_on');
                $table->timestamps();
                $table->unique(['user_id', 'plan_id', 'day_number']);
            });
        }
        if (! Schema::hasTable('sermon_comments')) {
            Schema::create('sermon_comments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('sermon_id')->constrained('sermons')->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('parent_id')->nullable()->constrained('sermon_comments')->nullOnDelete();
                $table->longText('body');
                $table->string('status', 20)->default('published');
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('payment_webhook_events')) {
            Schema::create('payment_webhook_events', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
                $table->string('provider', 50);
                $table->string('event_id', 191);
                $table->string('payload_hash', 64);
                $table->boolean('signature_valid')->default(false);
                $table->string('status', 20)->default('received');
                $table->text('error')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();
                $table->unique(['provider', 'event_id']);
            });
        }
        if (! Schema::hasTable('refunds')) {
            Schema::create('refunds', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('payment_transaction_id')->constrained('payment_transactions')->cascadeOnDelete();
                $table->decimal('amount', 14, 2);
                $table->string('currency', 10)->default('UGX');
                $table->string('reason')->nullable();
                $table->string('provider_reference')->nullable();
                $table->string('status', 20)->default('pending');
                $table->foreignId('processed_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('bank_transactions')) {
            Schema::create('bank_transactions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('account_id')->nullable()->constrained('chart_of_accounts')->nullOnDelete();
                $table->date('transaction_date');
                $table->string('description');
                $table->decimal('amount', 14, 2);
                $table->string('direction', 10)->default('in');
                $table->string('reference')->nullable();
                $table->timestamp('reconciled_at')->nullable();
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('pledge_payments')) {
            Schema::create('pledge_payments', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('pledge_id')->constrained('pledges')->cascadeOnDelete();
                $table->foreignId('giving_record_id')->nullable()->constrained('giving_records')->nullOnDelete();
                $table->decimal('amount', 14, 2);
                $table->timestamp('paid_at')->nullable();
                $table->timestamps();
            });
        }
        if (! Schema::hasTable('recurring_giving_runs')) {
            Schema::create('recurring_giving_runs', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('recurring_giving_id')->constrained('recurring_givings')->cascadeOnDelete();
                $table->date('due_at');
                $table->string('status', 20)->default('pending');
                $table->string('provider_reference')->nullable();
                $table->timestamp('processed_at')->nullable();
                $table->timestamps();
                $table->unique(['recurring_giving_id', 'due_at']);
            });
        }
        if (! Schema::hasTable('device_tokens')) {
            Schema::create('device_tokens', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->nullable()->constrained()->nullOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->string('token', 512);
                $table->string('platform', 30)->default('web');
                $table->boolean('is_active')->default(true);
                $table->timestamps();
                $table->unique('token');
            });
        }
        if (! Schema::hasTable('member_documents')) {
            Schema::create('member_documents', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('church_id')->constrained()->cascadeOnDelete();
                $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();
                $table->string('title');
                $table->string('path');
                $table->foreignId('uploaded_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        foreach ([
            'member_documents', 'device_tokens', 'recurring_giving_runs', 'pledge_payments',
            'bank_transactions', 'refunds', 'payment_webhook_events', 'sermon_comments',
            'bible_reading_progress', 'prayer_participations', 'testimonies', 'post_reports',
            'post_bookmarks', 'post_reactions', 'post_comments', 'posts', 'volunteer_shifts',
            'spiritual_profiles', 'service_roles', 'pastoral_cases', 'follow_ups',
        ] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
