<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        if (\Illuminate\Support\Facades\Schema::hasColumn('users', 'kategori_id')) {
            DB::statement("
                ALTER TABLE users 
                CHANGE kategori_id kategori VARCHAR(255)
            ");
        }
    }

    public function down()
    {
        DB::statement("
            ALTER TABLE users 
            CHANGE kategori kategori_id VARCHAR(255)
        ");
    }
};