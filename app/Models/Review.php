<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'film_id',
        'title',
        'content',
        'rating',
    ];

    protected $casts = [
        'rating' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function film()
    {
        return $this->belongsTo(Film::class);
    }

    protected static function booted()
    {
        static::created(function ($review) {
            $review->film->updateRating();
        });

        static::updated(function ($review) {
            $review->film->updateRating();
        });

        static::deleted(function ($review) {
            $review->film->updateRating();
        });
    }
}
