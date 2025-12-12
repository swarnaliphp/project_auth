<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillabale=[
        'name',
        'description',
        'price',
        'size',
        'image'
    ];
}
