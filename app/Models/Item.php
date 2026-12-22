<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    protected $fillable = ['name', 'price', 'stock'];

    // so the json has numbers, mysql gives decimals back as strings
    protected $casts = [
        'price' => 'float',
        'stock' => 'integer',
    ];
}
