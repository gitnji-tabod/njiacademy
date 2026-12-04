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
        Schema::table('courses', function (Blueprint $table): void {
            $table->text('learning_objectives')->nullable();
            $table->unsignedSmallInteger('credit_value')->nullable();
        });

        Schema::table('lessons', function (Blueprint $table): void {
            $table->text('learning_objectives')->nullable();
            $table->unsignedSmallInteger('estimated_duration_minutes')->nullable();
        });

        Schema::table('product_packages', function (Blueprint $table): void {
            $table->string('package_type', 48)->nullable();
            $table->foreignId('specialty_id')->nullable()->constrained()->restrictOnDelete();
            $table->foreignId('level_id')->nullable()->constrained()->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('product_packages', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('level_id');
            $table->dropConstrainedForeignId('specialty_id');
            $table->dropColumn('package_type');
        });

        Schema::table('lessons', function (Blueprint $table): void {
            $table->dropColumn(['learning_objectives', 'estimated_duration_minutes']);
        });

        Schema::table('courses', function (Blueprint $table): void {
            $table->dropColumn(['learning_objectives', 'credit_value']);
        });
    }
};
