<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ChefCertification extends Model
{
    protected $fillable = [
        'chef_id',
        'title',
        'file_path',
        'file_type',
        'is_verified',
    ];

    protected $casts = [
        'is_verified' => 'boolean',
    ];

    public function chef()
    {
        return $this->belongsTo(Chef::class);
    }
}
