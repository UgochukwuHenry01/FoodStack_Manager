<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChefPortfolio extends Model
{
    protected $fillable = [
        'chef_id',
        'image_path',
        'caption',
    ];

    public function chef()
    {
        return $this->belongsTo(Chef::class);
    }
}
