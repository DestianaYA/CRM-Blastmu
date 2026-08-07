<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Harga extends Model
{
    use HasFactory;

    protected $table = 'harga';

    protected $fillable = ['harga', 'user_id'];

    // Set primary key to user_id (1-to-1 relation with users)
    protected $primaryKey = 'user_id';

    // Matikan auto increment
    public $incrementing = false;

    // Nonaktifkan timestamps kalau tabelmu tidak punya created_at dan updated_at
    public $timestamps = false;

    // Beritahu Laravel bahwa model ini tidak punya primary key
    protected $keyType = 'string';
}
