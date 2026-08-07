<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WhatsappDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'phone',
        'device_token',
        'status',
        'is_active',
    ];

    /**
     * Get the user that owns the WhatsApp device.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function conversations()
    {
        return $this->hasMany(Conversation::class, 'device_id');
    }

    public function whatsappMessages()
    {
        return $this->hasMany(WhatsappMessage::class, 'device_id');
    }
}
