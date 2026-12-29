<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Pendaftaran extends Model
{
    protected $table = 'pendaftaran';

    protected $primaryKey = 'ID_Pendaftaran';

    public $timestamps = false;

    protected $fillable = [
        'ID_Volunteer',
        'ID_Kegiatan',
        'Tanggal_Pendaftaran',
        'Alamat',
        'Motivasi',
        'Pengalaman',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal_Pendaftaran' => 'date',
        ];
    }

    public function pembayaranTerakhir(): ?Pembayaran
    {
        return $this->pembayaran->sortByDesc('ID_Pembayaran')->first();
    }

    public function bisaDibayar(): bool
    {
        return (bool) $this->pembayaranTerakhir()?->perluDibayar() && ! $this->kegiatan?->sudahLewat();
    }

    /** Belum lunas dan kegiatannya sudah lewat. */
    public function tagihanKedaluwarsa(): bool
    {
        return (bool) $this->pembayaranTerakhir()?->perluDibayar() && ! $this->bisaDibayar();
    }

    /**
     * Satu sumber label status untuk semua halaman volunteer.
     *
     * @return array{teks: string, warna: string}
     */
    public function statusVolunteer(): array
    {
        $lewat = (bool) $this->kegiatan?->sudahLewat();

        if ($this->pembayaranTerakhir()?->perluDibayar()) {
            return $lewat
                ? ['teks' => 'Kedaluwarsa', 'warna' => 'merah']
                : ['teks' => 'Menunggu pembayaran', 'warna' => 'kuning'];
        }

        return $lewat ? ['teks' => 'Selesai', 'warna' => 'abu'] : ['teks' => 'Terdaftar', 'warna' => ''];
    }

    public function nomor(): string
    {
        return 'RR-REG-'.$this->Tanggal_Pendaftaran->format('Ymd').'-'.str_pad((string) $this->ID_Pendaftaran, 3, '0', STR_PAD_LEFT);
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(
            Volunteer::class,
            'ID_Volunteer',
            'ID_Volunteer'
        );
    }

    public function kegiatan(): BelongsTo
    {
        return $this->belongsTo(
            Kegiatan::class,
            'ID_Kegiatan',
            'ID_Kegiatan'
        );
    }

    public function pembayaran(): HasMany
    {
        return $this->hasMany(
            Pembayaran::class,
            'ID_Pendaftaran',
            'ID_Pendaftaran'
        );
    }
}
