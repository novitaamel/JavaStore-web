<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Souvenir extends Model
{
    protected $table = 'souvenir';

    protected $fillable = [
        'subcategory_id',
        'name',
        'description',
        'price',
        'stock',
        'image'
    ];

    public function subcategory()
    {
        return $this->belongsTo(SouvenirSubcategory::class, 'subcategory_id');
    }
}
