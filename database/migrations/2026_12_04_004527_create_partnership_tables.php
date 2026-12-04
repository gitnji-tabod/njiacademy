<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('partnerships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->constrained('users')->restrictOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('approved_at')->nullable();
            $table->timestamps();
        });

        Schema::create('partnership_programmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partnership_id')->constrained()->cascadeOnDelete();
            $table->foreignId('programme_id')->constrained()->restrictOnDelete();
            $table->string('status', 24)->default('active')->index();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->timestamps();
            $table->unique(['partnership_id', 'programme_id']);
        });

        Schema::create('partnership_cohorts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partnership_programme_id')->constrained()->cascadeOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->string('name');
            $table->string('code', 64)->unique();
            $table->string('status', 24)->default('planned')->index();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->timestamps();
            $table->index(['partnership_programme_id', 'academic_year_id']);
        });

        Schema::create('partnership_enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partnership_programme_id')->constrained()->restrictOnDelete();
            $table->foreignId('partnership_cohort_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('partner_institution_id')->nullable()->constrained('institutions')->nullOnDelete();
            $table->foreignId('submitted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('source', 24)->default('direct');
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamps();
            $table->unique(
                ['partnership_programme_id', 'user_id'],
                'partnership_enrolments_unique_learner',
            );
            $table->index(['user_id', 'status']);
        });

        Schema::create('partnership_course_enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('partnership_enrolment_id')->constrained()->cascadeOnDelete();
            $table->foreignId('partnership_cohort_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('active')->index();
            $table->timestamp('assigned_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(
                ['partnership_enrolment_id', 'course_id'],
                'partnership_course_enrolments_unique',
            );
        });

        Schema::create('platform_tutor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('partnership_cohort_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->timestamps();
            $table->unique(
                ['user_id', 'partnership_cohort_id', 'course_id'],
                'platform_tutor_assignments_unique',
            );
            $table->index(['partnership_cohort_id', 'revoked_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('platform_tutor_assignments');
        Schema::dropIfExists('partnership_course_enrolments');
        Schema::dropIfExists('partnership_enrolments');
        Schema::dropIfExists('partnership_cohorts');
        Schema::dropIfExists('partnership_programmes');
        Schema::dropIfExists('partnerships');
    }
};
