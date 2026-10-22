<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE social_accounts MODIFY platform ENUM('facebook', 'instagram', 'tiktok', 'youtube', 'twitter', 'pinterest') NOT NULL");
        }

        Schema::table('posts', function (Blueprint $table) {
            $table->json('platform_options')->nullable()->after('ai_metadata');
        });
    }

    public function down(): void
    {
        Schema::table('posts', function (Blueprint $table) {
            $table->dropColumn('platform_options');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE social_accounts MODIFY platform ENUM('facebook', 'instagram', 'tiktok') NOT NULL");
        }
    }
};
