<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisTransaksiLain extends Model
{
    protected $table = 'jenis_transaksi_lain';

    protected $primaryKey = 'ID_Jenis_Transaksi_Lain';

    protected $fillable = [
        'ID_Mandala',
        'Tipe',
        'Nama',
    ];
}
