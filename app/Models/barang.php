<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class barang extends Model
{
    protected $tabel = 'produk';
     protected $fillable = [
        'nama',
        'id_kategori',
        'qty',
        'harga_beli',
        'harga_jual',
    ];
}
