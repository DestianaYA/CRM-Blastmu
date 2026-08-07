<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kontent extends Model
{
    use HasFactory;

    protected $table = 'kontent';

    protected $fillable = [
        'role', 'notif', 'sk', 'user_id', 'type'
    ];

    public function scopeForRole($query, string $role)
    {
        return $query->where('role', $role);
    }

    public function badgeColor(): string
    {
        return match ($this->type) {
            'price_change' => 'warning',
            'new_feature'  => 'success',
            'maintenance'  => 'danger',
            default        => 'info',
        };
    }

    public function badgeLabel(): string
    {
        return match ($this->type) {
            'price_change' => 'Perubahan Harga',
            'new_feature'  => 'Fitur Baru',
            'maintenance'  => 'Maintenance',
            default        => 'Info',
        };
    }
}