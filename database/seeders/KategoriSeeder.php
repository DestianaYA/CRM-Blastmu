<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kategori; 


class KategoriSeeder extends Seeder
{
    public function run(): void
    {
        Kategori::create([
            'name' => 'Gold Member',
            'jumlah_anggota' => 25,
            'fee' => 50000,
            'id' => 1,
            'user_id' => 1,
        ]);

        Kategori::create([
            'name' => 'Silver Member',
            'jumlah_anggota' => 15,
            'fee' => 30000,
            'id' => 2,
            'user_id' => 1,
        ]);

        Kategori::create([
            'name' => 'Bronze Member',
            'jumlah_anggota' => 10,
            'fee' => 20000,
            'id' => 3,
            'user_id' => 1,
        ]);
    }
}