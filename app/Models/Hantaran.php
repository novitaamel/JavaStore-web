<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Hantaran extends Model
{
    protected $table = 'hantaran';

    protected $fillable = [
        'name', 'description', 'price', 'stock', 'image'
    ];
}
