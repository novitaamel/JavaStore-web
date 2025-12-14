<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SouvenirSubcategory extends Model
{
    protected $table = 'souvenir_subcategories';

    protected $fillable = [
        'name', 'slug', 'icon'
    ];

    public function produk()
    {
        return $this->hasMany(Souvenir::class, 'subcategory_id');
    }
}
