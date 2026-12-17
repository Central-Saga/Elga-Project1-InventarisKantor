<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sessions', function (Blueprint $table) {
            $table->foreign('user_id')->references('id')->on('users')->nullOnDelete();
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('asset_loans', function (Blueprint $table) {
            $table->index('user_id');
        });

        Schema::table('atk_transactions', function (Blueprint $table) {
            $table->index('atk_id');
        });

        Schema::table('atk_requests', function (Blueprint $table) {
            $table->index('user_id');
            $table->index('atk_id');
        });
    }

    public function down(): void
    {
        Schema::table('atk_requests', function (Blueprint $table) {
            $table->dropIndex(['atk_id']);
            $table->dropIndex(['user_id']);
        });

        Schema::table('atk_transactions', function (Blueprint $table) {
            $table->dropIndex(['atk_id']);
        });

        Schema::table('asset_loans', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('activity_logs', function (Blueprint $table) {
            $table->dropIndex(['user_id']);
        });

        Schema::table('sessions', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
        });
    }
};
