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
        Schema::create('departments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 64)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('programmes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->constrained()->restrictOnDelete();
            $table->string('code', 64)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('qualification', 64)->default('HND');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('specialties', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->constrained()->restrictOnDelete();
            $table->string('code', 64)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            $table->index(['programme_id', 'is_active']);
        });

        Schema::create('levels', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('code')->unique();
            $table->string('name');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('academic_years', function (Blueprint $table) {
            $table->id();
            $table->string('code', 24)->unique();
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status', 24)->default('planned')->index();
            $table->timestamps();
        });

        Schema::create('semesters', function (Blueprint $table) {
            $table->id();
            $table->foreignId('academic_year_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('number');
            $table->string('name');
            $table->date('starts_on');
            $table->date('ends_on');
            $table->string('status', 24)->default('planned')->index();
            $table->timestamps();
            $table->unique(['academic_year_id', 'number']);
        });

        Schema::create('courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_institution_id')->nullable()->constrained('institutions')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('code', 64)->unique();
            $table->string('slug')->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->string('status', 24)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->softDeletes();
            $table->timestamps();
            $table->index(['owner_institution_id', 'status']);
        });

        Schema::create('programme_courses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('programme_id')->constrained()->cascadeOnDelete();
            $table->foreignId('specialty_id')->constrained()->restrictOnDelete();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(
                ['programme_id', 'specialty_id', 'level_id', 'semester_id', 'course_id'],
                'programme_courses_unique_path',
            );
            $table->index(['programme_id', 'academic_year_id', 'semester_id']);
        });

        Schema::create('institution_enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->restrictOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('programme_id')->constrained()->restrictOnDelete();
            $table->foreignId('specialty_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('active')->index();
            $table->date('enrolled_on')->nullable();
            $table->date('ended_on')->nullable();
            $table->timestamps();
            $table->unique(
                ['institution_id', 'user_id', 'programme_id', 'academic_year_id'],
                'institution_enrolments_unique_period',
            );
            $table->index(['user_id', 'status']);
        });

        Schema::create('institution_course_offerings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_id')->constrained()->restrictOnDelete();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->foreignId('programme_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('specialty_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('level_id')->constrained()->restrictOnDelete();
            $table->foreignId('academic_year_id')->constrained()->restrictOnDelete();
            $table->foreignId('semester_id')->constrained()->restrictOnDelete();
            $table->string('offering_code', 64);
            $table->string('status', 24)->default('planned')->index();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->timestamps();
            $table->unique(['institution_id', 'offering_code'], 'institution_offering_code_unique');
            $table->index(['institution_id', 'academic_year_id', 'semester_id']);
        });

        Schema::create('institution_course_enrolments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_course_offering_id')->constrained()->cascadeOnDelete();
            $table->foreignId('institution_enrolment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('enrolled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('active')->index();
            $table->timestamp('enrolled_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->unique(
                ['institution_course_offering_id', 'user_id'],
                'institution_course_enrolment_unique',
            );
        });

        Schema::create('course_offering_tutors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('institution_course_offering_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->restrictOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            $table->unique(
                ['institution_course_offering_id', 'user_id'],
                'course_offering_tutors_unique',
            );
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('course_offering_tutors');
        Schema::dropIfExists('institution_course_enrolments');
        Schema::dropIfExists('institution_course_offerings');
        Schema::dropIfExists('institution_enrolments');
        Schema::dropIfExists('programme_courses');
        Schema::dropIfExists('courses');
        Schema::dropIfExists('semesters');
        Schema::dropIfExists('academic_years');
        Schema::dropIfExists('levels');
        Schema::dropIfExists('specialties');
        Schema::dropIfExists('programmes');
        Schema::dropIfExists('departments');
    }
};
