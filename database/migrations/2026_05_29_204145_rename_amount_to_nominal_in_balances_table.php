<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE balances CHANGE amount nominal BIGINT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE balances CHANGE nominal amount BIGINT');
    }
};