<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UndanganSubcategory extends Model
{
    protected $table = 'undangan_subcategories';

    protected $fillable = [
        'name', 'slug', 'icon'
    ];

    public function produk()
    {
        return $this->hasMany(Undangan::class, 'subcategory_id');
    }
}
