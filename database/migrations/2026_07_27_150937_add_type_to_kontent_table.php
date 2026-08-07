<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('kontent', function (Blueprint $table) {
            $table->enum('type', ['info', 'price_change', 'new_feature', 'maintenance'])
                ->default('info')
                ->after('sk');
        });
    }

    public function down()
    {
        Schema::table('kontent', function (Blueprint $table) {
            $table->dropColumn('type');
        });
    }
};