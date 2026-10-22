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
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('title')->nullable();
            $table->text('caption');
            $table->json('hashtags')->nullable();
            $table->text('ai_prompt')->nullable();
            $table->string('ai_tone', 64)->nullable();
            $table->string('target_language', 16)->default('en');
            $table->json('ai_metadata')->nullable();
            $table->enum('status', ['draft', 'scheduled', 'publishing', 'published', 'partially_published', 'failed', 'cancelled'])->default('draft');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['user_id', 'status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
