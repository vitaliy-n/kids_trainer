<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name', 'email', 'password', 'locale',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function children()
    {
        return $this->hasMany(Child::class);
    }

    public function getActiveChildAttribute()
    {
        return $this->children()->active()->first();
    }

    public function child()
    {
        return $this->activeChild;
    }

    public function reminders()
    {
        return $this->hasMany(Reminder::class);
    }

    public function badges()
    {
        return $this->belongsToMany(Badge::class, 'user_badges')->withPivot('awarded_at');
    }

    public function stickers()
    {
        return $this->belongsToMany(Sticker::class, 'user_stickers')->withPivot('awarded_at');
    }
}
