<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;

class Kegiatan extends Model
{
    protected $table = 'kegiatan';

    protected $primaryKey = 'ID_Kegiatan';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'ID_Mandala',
        'Nama_Kegiatan',
        'Kategori',
        'Tanggal_Kegiatan',
        'Lokasi',
        'Waktu',
        'Penyelenggara',
        'Kuota',
        'Biaya',
        'Deskripsi',
        'Foto_Kegiatan',
        'Tujuan',
        'Aktivitas',
        'Persyaratan',
        'Perlengkapan',
    ];

    protected function casts(): array
    {
        return [
            'Tanggal_Kegiatan' => 'date',
            'Kuota' => 'integer',
        ];
    }

    public const PROGRAM_BAWAAN = ['Pendidikan', 'Lingkungan', 'Sosial'];

    /** Daftar program bawaan ditambah semua program yang pernah dipakai kegiatan. */
    public static function daftarProgram(): Collection
    {
        return static::query()->whereNotNull('Kategori')->where('Kategori', '<>', '')
            ->distinct()->pluck('Kategori')
            ->merge(self::PROGRAM_BAWAAN)
            ->unique(fn (string $nama): string => mb_strtolower($nama))
            ->sort()->values();
    }

    public function sudahLewat(): bool
    {
        return $this->Tanggal_Kegiatan->lt(today());
    }

    /** URL foto, atau null jika berkasnya tidak ada. */
    public function fotoUrl(): ?string
    {
        return $this->Foto_Kegiatan && Storage::disk('public')->exists($this->Foto_Kegiatan)
            ? asset('storage/'.$this->Foto_Kegiatan)
            : null;
    }

    // Relasi ke Mandala
    public function mandala(): BelongsTo
    {
        return $this->belongsTo(
            Mandala::class,
            'ID_Mandala',
            'ID_Mandala'
        );
    }

    // Relasi ke Pendaftaran
    public function pendaftaran(): HasMany
    {
        return $this->hasMany(
            Pendaftaran::class,
            'ID_Kegiatan',
            'ID_Kegiatan'
        );
    }

    // Relasi ke RAB
    public function rab(): HasOne
    {
        return $this->hasOne(
            Rab::class,
            'ID_Kegiatan',
            'ID_Kegiatan'
        );
    }
}
