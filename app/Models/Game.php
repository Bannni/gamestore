<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
    'title', 'description', 'price', 'genre', 'developer', 'image'
    // Hapus 'stock', tambah 'developer'
];
    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function averageRating()
    {
        return $this->reviews()->avg('rating') ?: 0;
    }

    public function totalReviews()
    {
        return $this->reviews()->count();
    }
}