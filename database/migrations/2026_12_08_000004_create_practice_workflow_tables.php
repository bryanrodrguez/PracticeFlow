<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('settings', function (Blueprint $table) {
            $table->string('key')->primary();
            $table->string('value');
        });

        Schema::create('practice_types', function (Blueprint $table) {
            $table->id();
            $table->foreignId('career_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->unsignedSmallInteger('required_hours');
            $table->boolean('active')->default(true);
            $table->timestamps();
        });

        Schema::create('practices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->cascadeOnDelete();
            $table->foreignId('practice_type_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->string('status', 20)->index();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->unsignedSmallInteger('required_hours')->nullable();
            $table->string('supervisor_name')->nullable();
            $table->string('supervisor_email')->nullable();
            $table->text('functions')->nullable();
            $table->text('decision_notes')->nullable();
            $table->timestamp('decided_at')->nullable();
            $table->string('evaluation_token', 64)->nullable()->unique();
            $table->text('tutor_recommendation')->nullable();
            $table->timestamps();
        });

        Schema::create('company_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_id')->unique()->constrained()->cascadeOnDelete();
            $table->json('ratings');
            $table->text('functions');
            $table->text('observations')->nullable();
            $table->timestamps();
        });

        Schema::create('practice_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_id')->constrained()->cascadeOnDelete();
            $table->unsignedTinyInteger('version');
            $table->string('file_path')->nullable();
            $table->date('delivered_on');
            $table->date('due_on')->nullable();
            $table->string('result', 1)->nullable();
            $table->text('notes')->nullable();
            $table->foreignId('evaluated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('evaluated_at')->nullable();
            $table->timestamps();
            $table->unique(['practice_id', 'version']);
        });

        Schema::create('practice_events', function (Blueprint $table) {
            $table->id();
            $table->foreignId('practice_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('description');
            $table->timestamps();
        });

        Schema::table('logbooks', function (Blueprint $table) {
            $table->foreignId('practice_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('must_change_password')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('must_change_password'));
        Schema::table('logbooks', fn (Blueprint $table) => $table->dropConstrainedForeignId('practice_id'));

        foreach (['practice_events', 'practice_reports', 'company_evaluations', 'practices', 'practice_types', 'settings'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
