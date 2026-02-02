<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Chef extends Model
{
    protected $fillable = [
        'user_id',
        'restaurant_name',
        'location',
        'phone',
        'avatar',

        // new profile fields
        'name',
        'specialty',
        'years_experience',
        'bio',

        // verification & approval
        'is_verified',
        'is_approved',

        // pricing
        'hourly_rate',
        'per_meal_rate',
        'average_rating',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
        'is_approved' => 'boolean',
        'hourly_rate' => 'decimal:2',
        'per_meal_rate' => 'decimal:2',
        'average_rating' => 'decimal:2',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function foods()
    {
        return $this->hasMany(ChefFood::class);
    }

    public function certifications()
    {
        return $this->hasMany(ChefCertification::class);
    }

    public function portfolios()
    {
        return $this->hasMany(ChefPortfolio::class);
    }

    public function availabilities()
    {
        return $this->hasMany(ChefAvailability::class);
    }

    public function bookings()
    {
        return $this->hasMany(ChefBooking::class);
    }

    public function reviews()
    {
        return $this->hasMany(ChefReview::class);
    }
}
