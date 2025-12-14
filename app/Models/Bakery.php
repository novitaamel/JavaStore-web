<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bakery extends Model
{
    protected $table = 'bakery';

    protected $fillable = [
        'name', 'description', 'price', 'stock', 'image'
    ];
}
