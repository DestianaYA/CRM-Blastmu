<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // 1. drop foreign key dulu
            $table->dropForeign(['kategori_id']);

            // 2. baru drop kolom
            $table->dropColumn('kategori_id');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {

            // rollback (kalau dibutuhkan)
            $table->unsignedBigInteger('kategori_id')->nullable();

            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategoris')
                  ->nullOnDelete();
        });
    }
};

