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
                $table->index(['church_id', 'status']);
                $table->index(['church_id', 'due_at']);
                $table->index('member_id');
                $table->index('visitor_id');
                $table->index('assigned_to');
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
                $table->index(['church_id', 'status']);
                $table->index(['church_id', 'opened_at']);
                $table->index('member_id');
                $table->index('pastor_id');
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
                $table->index(['church_id', 'is_active']);
                $table->index(['church_id', 'name']);
                $table->index('ministry_id');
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
                $table->index(['church_id', 'last_reviewed_at']);
                $table->index('reviewed_by');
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
                $table->index(['church_id', 'shift_date']);
                $table->index(['church_id', 'status']);
                $table->index(['volunteer_id', 'shift_date']);
                $table->index('service_role_id');
                $table->index('event_id');
                $table->index('ministry_id');
            });
        }
    }

    public function down(): void
    {
        foreach (['volunteer_shifts', 'spiritual_profiles', 'service_roles', 'pastoral_cases', 'follow_ups'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
