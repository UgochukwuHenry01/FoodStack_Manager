<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChefFood extends Model
{
    protected $table = 'chef_food';

    protected $fillable = [
        'chef_id',
        'name',
        'price',
        'images',
        'available',
    ];

    protected $casts = [
        'images' => 'array',
        'available' => 'boolean',
    ];

    public function chef()
    {
        return $this->belongsTo(Chef::class);
    }
}
