<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->index('medicine_id');
            $table->dropUnique(['medicine_id', 'batch_no']);
            $table->unique(['branch_id', 'medicine_id', 'batch_no']);
        });
    }

    public function down(): void
    {
        Schema::table('batches', function (Blueprint $table) {
            $table->dropUnique(['branch_id', 'medicine_id', 'batch_no']);
            $table->dropIndex(['medicine_id']);
            $table->unique(['medicine_id', 'batch_no']);
        });
    }
};
