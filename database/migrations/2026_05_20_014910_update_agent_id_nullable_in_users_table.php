<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;


return new class extends Migration
{
    public function up(): void
    {
        // 1. ubah 0 jadi NULL dulu
        DB::table('users')
            ->where('agent_id', 0)
            ->update(['agent_id' => null]);

        // 2. ubah kolom jadi nullable
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('agent_id')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('agent_id')->nullable(false)->change();
        });

        // optional: kembalikan NULL jadi 0
        DB::table('users')
            ->whereNull('agent_id')
            ->update(['agent_id' => 0]);
    }
};