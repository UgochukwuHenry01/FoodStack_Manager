<?php

namespace App\Models;

use App\Models\Food;
use Illuminate\Database\Eloquent\Model;

class FoodPrices extends Model
{
    //
     protected $fillable = ['food_id', 'price'];

    public function food()
    {
        return $this->belongsTo(Food::class);
    }
}
