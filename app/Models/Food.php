<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Food extends Model
{
    use HasFactory;

    protected $table = 'foods';

    protected $fillable = [
        'name',
        'image',
        'price',
        // optional for filtering
        'category',
        'market',
    ];

    // relation to all posted prices
    public function postPrices()
    {
        return $this->hasMany(\App\Models\Postprices::class);
    }

    // helper for eager-loading latest price per food
    public function latestPostPrice()
    {
        return $this->hasOne(\App\Models\Postprices::class)->latestOfMany();
    }

    // return current price (post price if available)
    public function currentPrice()
    {
        return $this->latestPostPrice?->price ?? $this->price;
    }
}
