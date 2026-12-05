<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    protected $table = 'notifikasi';

    protected $primaryKey = 'ID_Notifikasi';

    protected $fillable = [
        'Penerima_Tipe',
        'Penerima_ID',
        'Kunci_Unik',
        'Judul',
        'Pesan',
        'URL',
        'Dibaca_Pada',
    ];

    protected function casts(): array
    {
        return [
            'Dibaca_Pada' => 'datetime',
        ];
    }
}
