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
        Schema::create('course_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_id')->constrained()->restrictOnDelete();
            $table->string('code', 64);
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('status', 24)->default('draft')->index();
            $table->timestamps();
            $table->unique(['course_id', 'code']);
            $table->index(['course_id', 'position']);
        });

        Schema::create('lessons', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_module_id')->constrained()->cascadeOnDelete();
            $table->string('code', 64);
            $table->string('title');
            $table->text('summary')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('status', 24)->default('draft')->index();
            $table->timestamps();
            $table->unique(['course_module_id', 'code']);
            $table->index(['course_module_id', 'position']);
        });

        Schema::create('lesson_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('version');
            $table->longText('body');
            $table->string('status', 24)->default('draft')->index();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->unique(['lesson_id', 'version']);
        });

        Schema::create('content_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('owner_institution_id')->nullable()->constrained('institutions')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('storage_disk', 48)->default('private');
            $table->string('storage_key', 512)->unique();
            $table->string('file_name');
            $table->string('original_file_name')->nullable();
            $table->string('mime_type', 127);
            $table->unsignedBigInteger('byte_size');
            $table->char('checksum_sha256', 64)->nullable();
            $table->string('status', 24)->default('private')->index();
            $table->timestamps();
            $table->index(['owner_institution_id', 'status']);
        });

        Schema::create('content_asset_versions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_asset_id')->constrained()->cascadeOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->unsignedInteger('version');
            $table->string('storage_key', 512)->unique();
            $table->string('mime_type', 127);
            $table->unsignedBigInteger('byte_size');
            $table->char('checksum_sha256', 64)->nullable();
            $table->timestamps();
            $table->unique(['content_asset_id', 'version']);
        });

        Schema::create('resources', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->cascadeOnDelete();
            $table->foreignId('content_asset_id')->constrained()->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('position')->default(0);
            $table->string('status', 24)->default('private')->index();
            $table->timestamps();
            $table->index(['lesson_id', 'position']);
        });

        Schema::create('content_licences', function (Blueprint $table) {
            $table->id();
            $table->foreignId('content_asset_id')->constrained()->restrictOnDelete();
            $table->foreignId('owner_institution_id')->nullable()->constrained('institutions')->restrictOnDelete();
            $table->foreignId('licensee_institution_id')->nullable()->constrained('institutions')->restrictOnDelete();
            $table->string('licensee_scope', 24)->default('platform');
            $table->string('terms', 64);
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamp('revoked_at')->nullable();
            $table->foreignId('granted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['content_asset_id', 'revoked_at']);
        });

        Schema::create('content_publications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_version_id')->constrained()->restrictOnDelete();
            $table->foreignId('institution_id')->nullable()->constrained()->cascadeOnDelete();
            $table->foreignId('published_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('published')->index();
            $table->timestamp('published_at');
            $table->timestamp('unpublished_at')->nullable();
            $table->timestamps();
            $table->index(['institution_id', 'status', 'published_at']);
        });

        Schema::create('content_reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_version_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->restrictOnDelete();
            $table->string('status', 24)->default('pending')->index();
            $table->text('comments')->nullable();
            $table->timestamp('reviewed_at')->nullable();
            $table->timestamps();
            $table->index(['lesson_version_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('content_reviews');
        Schema::dropIfExists('content_publications');
        Schema::dropIfExists('content_licences');
        Schema::dropIfExists('resources');
        Schema::dropIfExists('content_asset_versions');
        Schema::dropIfExists('content_assets');
        Schema::dropIfExists('lesson_versions');
        Schema::dropIfExists('lessons');
        Schema::dropIfExists('course_modules');
    }
};
