<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kafe extends Model
{
    protected $table = 'kafes';

    protected $fillable = [
        'name',
        'category',
        'price_range',
        'address',
        'area',
        'phone',
        'hours',
        'description',
        'image_url',
        'map_url',
    ];
}