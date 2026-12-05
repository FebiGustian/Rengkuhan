<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransaksiLain extends Model
{
    protected $table = 'transaksi_lain';

    protected $primaryKey = 'ID_Transaksi_Lain';

    public $timestamps = false;

    protected $fillable = [
        'ID_Mandala',
        'ID_Akun',
        'Tanggal',
        'Tipe',
        'Jenis',
        'Nama_Barang',
        'Harga_Barang',
        'Qty',
        'Posisi',
        'Nominal',
        'Deskripsi',
        'Bukti_Nota',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal' => 'date',
            'Nominal' => 'decimal:2',
            'Harga_Barang' => 'decimal:2',
            'Qty' => 'integer',
        ];
    }

    public function mandala(): BelongsTo
    {
        return $this->belongsTo(Mandala::class, 'ID_Mandala', 'ID_Mandala');
    }

    public function coa(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'ID_Akun', 'ID_Akun');
    }

    public function items(): HasMany
    {
        return $this->hasMany(TransaksiLainItem::class, 'ID_Transaksi_Lain', 'ID_Transaksi_Lain');
    }
}
