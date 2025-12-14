<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Undangan extends Model
{
    protected $table = 'undangan';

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
        return $this->belongsTo(UndanganSubcategory::class, 'subcategory_id');
    }
}
