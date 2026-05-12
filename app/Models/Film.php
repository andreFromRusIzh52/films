<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Film extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'original_title',
        'description',
        'director',
        'year',
        'duration',
        'genre',
        'country',
        'poster',
        'rating',
    ];

    protected $casts = [
        'rating' => 'decimal:1',
    ];

    public function reviews()
    {
        return $this->hasMany(Review::class);
    }

    public function updateRating()
    {
        $avgRating = $this->reviews()->avg('rating');
        $this->rating = round($avgRating, 1) ?? 0;
        $this->save();
    }
}
