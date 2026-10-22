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
        Schema::create('post_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('post_id')->constrained()->cascadeOnDelete();
            $table->foreignId('social_account_id')->constrained()->cascadeOnDelete();
            $table->timestamp('scheduled_at');
            $table->enum('status', ['pending', 'queued', 'processing', 'submitted', 'published', 'failed', 'cancelled'])->default('pending');
            $table->unsignedSmallInteger('attempts')->default(0);
            $table->unsignedSmallInteger('max_attempts')->default(5);
            $table->string('provider_post_id')->nullable();
            $table->string('queue_job_id')->nullable();
            $table->timestamp('queued_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->text('last_error')->nullable();
            $table->json('provider_response')->nullable();
            $table->timestamps();

            $table->unique(['post_id', 'social_account_id'], 'post_schedule_target_unique');
            $table->index(['status', 'scheduled_at']);
            $table->index(['social_account_id', 'status', 'scheduled_at'], 'post_schedule_account_due_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_schedules');
    }
};
