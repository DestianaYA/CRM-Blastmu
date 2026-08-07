<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'kategori_id')) {
                $table->unsignedBigInteger('kategori_id')->nullable()->after('id');
            }

            // jika ingin relasi foreign key (opsional tapi disarankan)
            $table->foreign('kategori_id')
                  ->references('id')
                  ->on('kategori')
                  ->nullOnDelete(); // otomatis jadi NULL jika kategori dihapus
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['kategori_id']);
            $table->dropColumn('kategori_id');
        });
    }
};