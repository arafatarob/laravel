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
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('platform', 32);
            $table->string('account_type', 32)->nullable();
            $table->string('provider_user_id')->nullable();
            $table->string('platform_account_id');
            $table->string('display_name')->nullable();
            $table->string('username')->nullable();
            $table->text('access_token')->nullable();
            $table->text('refresh_token')->nullable();
            $table->text('api_credentials')->nullable();
            $table->json('scopes')->nullable();
            $table->timestamp('access_token_expires_at')->nullable();
            $table->timestamp('refresh_token_expires_at')->nullable();
            $table->enum('status', ['connected', 'expired', 'reauth_required', 'disconnected'])->default('connected');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'platform', 'platform_account_id'], 'social_accounts_owner_platform_account_unique');
            $table->index(['user_id', 'platform', 'status']);
            $table->index('access_token_expires_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
