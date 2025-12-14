<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaraPemesanan extends Model
{
    public $timestamps = false;

    protected $table = 'cara_pemesanan';

    protected $fillable = ['isi'];
}

