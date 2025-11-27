<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penjualan extends Model
{
    protected $fillable = [
        'admin',
        'nama_barang',
        'harga',
        'jumlah',
        'total',
        'tanggal',
        'diskon',
        'subtotal',
        'metode_pembayaran',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'admin');
    }

    public function barang()
    {
        return $this->belongsTo(barang::class, 'nama_barang');
    }
}
