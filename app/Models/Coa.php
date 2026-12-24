<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coa extends Model
{
    protected $table = 'coa';

    protected $primaryKey = 'ID_Akun';

    public $timestamps = false;

    protected $fillable = [
        'Nama_Akun',
        'Jenis_Akun',
        'Posisi',
        'No_Akun',
        'ID_Klasifikasi',
        'Peran',
    ];

    public function scopeUrutAkun(Builder $query): void
    {
        // Digit pertama = jenis, dua digit pertama = klasifikasi, sisanya nomor urut.
        $query->orderByRaw('SUBSTR(No_Akun, 1, 2)')->orderByRaw('LENGTH(No_Akun)')->orderBy('No_Akun');
    }

    protected function label(): Attribute
    {
        return Attribute::get(fn (): string => trim($this->No_Akun.' '.$this->Nama_Akun));
    }

    public function klasifikasi(): BelongsTo
    {
        return $this->belongsTo(KlasifikasiAkun::class, 'ID_Klasifikasi', 'ID_Klasifikasi');
    }

    public function jurnalUmum(): HasMany
    {
        return $this->hasMany(
            JurnalUmum::class,
            'ID_Akun',
            'ID_Akun'
        );
    }
}
