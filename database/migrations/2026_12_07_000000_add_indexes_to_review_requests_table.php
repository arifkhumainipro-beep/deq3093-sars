<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * CR-003: Add composite database indexes to speed up admin & student dashboard queries.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('review_requests', function (Blueprint $table) {
            $table->index(['user_id', 'status'], 'idx_review_requests_user_status');
            $table->index(['status', 'created_at'], 'idx_review_requests_status_created');
        });
    }

    public function down(): void
    {
        Schema::table('review_requests', function (Blueprint $table) {
            $table->dropIndex('idx_review_requests_user_status');
            $table->dropIndex('idx_review_requests_status_created');
        });
    }
};
