<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransaksiLainItem extends Model
{
    protected $table = 'transaksi_lain_items';

    protected $primaryKey = 'ID_Transaksi_Lain_Item';

    public $timestamps = false;

    protected $fillable = [
        'ID_Transaksi_Lain',
        'Nama_Barang',
        'Harga_Barang',
        'Qty',
        'Total',
    ];

    protected function casts(): array
    {
        return [
            'Harga_Barang' => 'decimal:2',
            'Qty' => 'integer',
            'Total' => 'decimal:2',
        ];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(TransaksiLain::class, 'ID_Transaksi_Lain', 'ID_Transaksi_Lain');
    }
}
