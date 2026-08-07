<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    use HasRoles;
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * Relasi agent
     */
    public function agent()
    {
        return $this->belongsTo(User::class, 'agent_id');
    }

    /**
     * Relasi client milik agent
     */
    public function clients()
    {
        return $this->hasMany(User::class, 'agent_id');
    }

    /**
     * Relasi messages
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Relasi device WhatsApp milik user
     */
    public function device()
    {
        return $this->hasOne(WhatsappDevice::class);
    }

    /**
     * Relasi kontak milik user
     */
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }

    /**
     * Relasi percakapan/inbox milik user
     */
    public function conversations()
    {
        return $this->hasMany(Conversation::class);
    }

    /**
     * Relasi pesan WhatsApp (inbox/outbox) milik user
     */
    public function whatsappMessages()
    {
        return $this->hasMany(WhatsappMessage::class);
    }

    /**
     * Relasi balance
     */
    public function balance()
    {
        return $this->hasOne(Balance::class);
    }
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    public function latestOrder()
{
    return $this->hasOne(Order::class)->latestOfMany();
}
    /**
     * Fillable
     */
    protected $fillable = [
        'name',
        'phone_number',
        'email',
        'password',
        'role',
        'profile_image',
        'address',
        'agent_id',
    ];

    /**
     * Hidden
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casts
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Default attributes
     */
    protected $attributes = [
        'agent_id' => null,
    ];
}