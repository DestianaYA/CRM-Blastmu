<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    protected $table = 'kategori';

    protected $fillable = [
        'name', 'jumlah_anggota', 'fee', 'user_id'
    ];
    public function users()
    {
        return $this->hasMany(User::class);
    }
}