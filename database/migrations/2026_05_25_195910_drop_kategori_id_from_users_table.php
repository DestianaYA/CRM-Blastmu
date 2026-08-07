<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Preserving kategori_id column as it is actively used in model and controller logic.
    }

    public function down(): void
    {
        //
    }
};