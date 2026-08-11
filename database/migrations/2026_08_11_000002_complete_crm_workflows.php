<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table): void {
            $table->foreignId('project_id')->nullable()->after('deal_id')->constrained()->nullOnDelete();
        });

        Schema::table('milestones', function (Blueprint $table): void {
            $table->foreignId('project_id')->nullable()->after('id')->constrained()->nullOnDelete();
        });

        foreach (['meetings', 'visits'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->foreignId('contact_id')->nullable()->after('id')->constrained()->nullOnDelete();
                $table->foreignId('assigned_to')->nullable()->after('contact_id')->constrained('users')->nullOnDelete();
            });
        }

        Schema::table('leads', function (Blueprint $table): void {
            $table->timestamp('converted_at')->nullable();
            $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('deal_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::create('form_submissions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('form_id')->constrained()->cascadeOnDelete();
            $table->json('data');
            $table->string('submitter_email')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::table('emails', function (Blueprint $table): void {
            $table->text('failure_reason')->nullable();
        });

        Schema::table('backups', function (Blueprint $table): void {
            $table->string('status')->default('pending');
            $table->unsignedBigInteger('size')->nullable();
            $table->string('checksum', 64)->nullable();
            $table->timestamp('completed_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('backups', function (Blueprint $table): void {
            $table->dropColumn(['status', 'size', 'checksum', 'completed_at']);
        });

        Schema::table('emails', function (Blueprint $table): void {
            $table->dropColumn('failure_reason');
        });

        Schema::dropIfExists('form_submissions');

        Schema::table('leads', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('deal_id');
            $table->dropConstrainedForeignId('company_id');
            $table->dropConstrainedForeignId('contact_id');
            $table->dropColumn('converted_at');
        });

        foreach (['visits', 'meetings'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table): void {
                $table->dropConstrainedForeignId('assigned_to');
                $table->dropConstrainedForeignId('contact_id');
            });
        }

        Schema::table('milestones', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('project_id');
        });

        Schema::table('tasks', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('project_id');
        });
    }
};
