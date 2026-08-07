<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE top_ups CHANGE amount nominal BIGINT');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE top_ups CHANGE nominal amount BIGINT');
    }
};