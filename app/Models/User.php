<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'is_admin'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'is_admin' => 'boolean',
    ];

    // Relationship dengan reviews
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    // Cek apakah user adalah admin
    public function isAdmin(): bool
    {
        return $this->is_admin === true;
    }

    // Cek apakah user sudah mereview game tertentu
    public function hasReviewed($gameId): bool
    {
        return $this->reviews()->where('game_id', $gameId)->exists();
    }
}