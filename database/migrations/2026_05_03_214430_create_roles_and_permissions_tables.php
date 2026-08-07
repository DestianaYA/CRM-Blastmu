<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (Schema::hasTable('kategori')) {
            Schema::table('kategori', function (Blueprint $table) {
                if (!Schema::hasColumn('kategori', 'user_id')) {
                    $table->unsignedBigInteger('user_id');
                }
            });
        }
    }
    public function down(): void
    {
        Schema::dropIfExists('roles');
        Schema::dropIfExists('permissions');
    }
};