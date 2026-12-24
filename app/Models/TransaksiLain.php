<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class TransaksiLain extends Model
{
    public const STATUS_DRAF = 'draf';

    public const STATUS_TERUNGGAH = 'terunggah';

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
        'Status',
        'ID_Akun_Debit',
        'ID_Akun_Kredit',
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

    public function akunDebit(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'ID_Akun_Debit', 'ID_Akun');
    }

    public function akunKredit(): BelongsTo
    {
        return $this->belongsTo(Coa::class, 'ID_Akun_Kredit', 'ID_Akun');
    }

    /** Barang dari tabel item, atau dari kolom lama untuk transaksi sebelum tabel item ada. */
    public function daftarBarang(): Collection
    {
        if ($this->items->isEmpty() && $this->Nama_Barang) {
            return collect([['nama' => $this->Nama_Barang, 'harga' => (float) $this->Harga_Barang, 'qty' => $this->Qty]]);
        }

        return $this->items->toBase()->map(fn (TransaksiLainItem $item): array => [
            'nama' => $item->Nama_Barang, 'harga' => (float) $item->Harga_Barang, 'qty' => $item->Qty,
        ]);
    }

    public function isDraf(): bool
    {
        return $this->Status === self::STATUS_DRAF;
    }

    public function siapDiunggah(): bool
    {
        return $this->ID_Akun_Debit && $this->ID_Akun_Kredit
            && $this->ID_Akun_Debit !== $this->ID_Akun_Kredit
            && (float) $this->Nominal > 0
            && $this->Bukti_Nota;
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
