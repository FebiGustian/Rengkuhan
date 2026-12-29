<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pembayaran extends Model
{
    protected $table = 'pembayaran';

    protected $primaryKey = 'ID_Pembayaran';

    public $timestamps = false;

    protected $fillable = [
        'ID_Pendaftaran',
        'Order_ID',
        'Snap_Token',
        'Midtrans_Transaction_ID',
        'Nominal',
        'Metode_Pembayaran',
        'Status',
        'Waktu_Bayar',
    ];

    protected function casts(): array
    {
        return [
            'Nominal' => 'decimal:2',
            'Waktu_Bayar' => 'datetime',
        ];
    }

    public function nomor(): string
    {
        $tanggal = $this->pendaftaran?->Tanggal_Pendaftaran?->format('Ymd') ?? '00000000';

        return 'RR-TXN-'.$tanggal.'-'.str_pad((string) $this->ID_Pembayaran, 3, '0', STR_PAD_LEFT);
    }

    public function statusTampil(): string
    {
        return match ($this->Status) {
            'Menunggu' => 'Menunggu pembayaran',
            'Menunggu Verifikasi' => 'Menunggu verifikasi',
            'Kadaluarsa' => 'Kedaluwarsa',
            default => $this->Status,
        };
    }

    public function tanggalBayar(): string
    {
        return $this->Waktu_Bayar?->format('d/m/Y H.i')
            ?? ($this->Status === 'Lunas' ? 'Tidak tercatat' : 'Belum dibayar');
    }

    public function perluDibayar(): bool
    {
        return $this->Status !== 'Lunas' && (float) $this->Nominal > 0;
    }

    /** Tagihan hanya bisa dibayar selama kegiatannya belum lewat. */
    public function bisaDibayar(): bool
    {
        return $this->perluDibayar() && ! $this->pendaftaran?->kegiatan?->sudahLewat();
    }

    public function pendaftaran(): BelongsTo
    {
        return $this->belongsTo(
            Pendaftaran::class,
            'ID_Pendaftaran',
            'ID_Pendaftaran'
        );
    }

    public function jurnalUmum(): HasMany
    {
        return $this->hasMany(
            JurnalUmum::class,
            'ID_Pembayaran',
            'ID_Pembayaran'
        );
    }
}
