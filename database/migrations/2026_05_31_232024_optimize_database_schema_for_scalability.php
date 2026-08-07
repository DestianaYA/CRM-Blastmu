<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Data Integrity Cleanup (Remove orphaned foreign key rows before creating constraints)
        // Clean up orphaned records in 'hargas' table
        if (Schema::hasTable('hargas')) {
            $validUserIds = DB::table('users')->pluck('id')->toArray();
            DB::table('hargas')
                ->whereNotIn('user_id', $validUserIds)
                ->delete();
        }

        // Clean up orphaned records in 'top_ups' table
        if (Schema::hasTable('top_ups')) {
            $validUserIds = DB::table('users')->pluck('id')->toArray();
            DB::table('top_ups')
                ->whereNotNull('user_id')
                ->whereNotIn('user_id', $validUserIds)
                ->delete();
        }

        // Clean up orphaned records in 'kategoris' table
        if (Schema::hasTable('kategoris')) {
            $validUserIds = DB::table('users')->pluck('id')->toArray();
            DB::table('kategoris')
                ->whereNotIn('user_id', $validUserIds)
                ->delete();
        }

        // Clean up orphaned parent references in 'users' table
        if (Schema::hasTable('users')) {
            $validUserIds = DB::table('users')->pluck('id')->toArray();
            DB::table('users')
                ->whereNotNull('agent_id')
                ->whereNotIn('agent_id', $validUserIds)
                ->update(['agent_id' => null]);
        }


        // 2. Apply Schema Optimizations & Indexes
        
        // Optimize 'hargas' Table
        if (Schema::hasTable('hargas')) {
            // Remove auto-increment property from user_id using raw SQL to avoid Doctrine DBAL bugs
            DB::statement("ALTER TABLE hargas MODIFY user_id BIGINT UNSIGNED NOT NULL;");

            Schema::table('hargas', function (Blueprint $table) {
                // Add foreign key constraint
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Optimize 'users' Table (agent_id relation)
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                // Ensure agent_id has index and proper foreign key
                $table->index('agent_id');
                $table->foreign('agent_id')->references('id')->on('users')->onDelete('set null');
            });
        }

        // Optimize 'top_ups' Table
        if (Schema::hasTable('top_ups')) {
            Schema::table('top_ups', function (Blueprint $table) {
                // Add foreign key constraint directly (already typed correctly)
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Optimize 'kategoris' Table
        if (Schema::hasTable('kategoris')) {
            Schema::table('kategoris', function (Blueprint $table) {
                // Add foreign key constraint directly (already typed correctly)
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }

        // Optimize 'items' Table Status Index
        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table) {
                $table->index('status');
            });
        }

        // Optimize 'orders' Table Status Index
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->index('status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Rollback optimizations
        
        if (Schema::hasTable('orders')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->dropIndex(['status']);
            });
        }

        if (Schema::hasTable('items')) {
            Schema::table('items', function (Blueprint $table) {
                $table->dropIndex(['status']);
            });
        }

        if (Schema::hasTable('kategoris')) {
            Schema::table('kategoris', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        }

        if (Schema::hasTable('top_ups')) {
            Schema::table('top_ups', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
        }

        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                $table->dropForeign(['agent_id']);
                $table->dropIndex(['agent_id']);
            });
        }

        if (Schema::hasTable('hargas')) {
            Schema::table('hargas', function (Blueprint $table) {
                $table->dropForeign(['user_id']);
            });
            // Re-enable MySQL auto-increment for user_id (for rollback state)
            DB::statement("ALTER TABLE hargas MODIFY user_id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT;");
        }
    }
};
