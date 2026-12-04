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
        Schema::create('tutor_contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('reference', 96)->unique();
            $table->char('currency', 3)->default('XAF');
            $table->unsignedBigInteger('compensation_amount')->default(0);
            $table->string('status', 24)->default('draft')->index();
            $table->date('starts_on')->nullable();
            $table->date('ends_on')->nullable();
            $table->timestamp('signed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('tutor_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tutor_contract_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('institution_course_offering_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('platform_tutor_assignment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status', 24)->default('active')->index();
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            $table->index(['tutor_id', 'status']);
        });

        Schema::create('tutor_payouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_id')->constrained('users')->restrictOnDelete();
            $table->foreignId('tutor_contract_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->char('currency', 3)->default('XAF');
            $table->unsignedBigInteger('amount');
            $table->date('period_starts_on');
            $table->date('period_ends_on');
            $table->string('status', 24)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
            $table->index(['tutor_id', 'status', 'period_ends_on']);
        });

        Schema::create('payout_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tutor_payout_id')->constrained()->restrictOnDelete();
            $table->string('provider', 48);
            $table->string('external_transaction_id', 160);
            $table->unsignedBigInteger('amount');
            $table->char('currency', 3)->default('XAF');
            $table->string('status', 24)->index();
            $table->json('provider_data')->nullable();
            $table->timestamp('processed_at')->nullable();
            $table->timestamps();
            $table->unique(['provider', 'external_transaction_id'], 'payout_transaction_provider_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payout_transactions');
        Schema::dropIfExists('tutor_payouts');
        Schema::dropIfExists('tutor_assignments');
        Schema::dropIfExists('tutor_contracts');
    }
};
