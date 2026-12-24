<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KlasifikasiAkun extends Model
{
    /** Urutan jenis akun sesuai format akuntansi. Angkanya menjadi digit pertama nomor akun. */
    public const JENIS = ['Aset' => 1, 'Utang' => 2, 'Modal' => 3, 'Pendapatan' => 4, 'Beban' => 5];

    protected $table = 'klasifikasi_akun';

    protected $primaryKey = 'ID_Klasifikasi';

    public $timestamps = false;

    protected $fillable = ['Nomor', 'Nama', 'Jenis'];

    public function akun(): HasMany
    {
        return $this->hasMany(Coa::class, 'ID_Klasifikasi', 'ID_Klasifikasi');
    }

    /** Nomor akun berikutnya, misalnya klasifikasi 11 menghasilkan 111, 112, dan seterusnya. */
    public function nomorAkunBerikutnya(): string
    {
        $terakhir = $this->akun()->pluck('No_Akun')
            ->map(fn (?string $nomor): int => (int) substr((string) $nomor, strlen($this->Nomor)))
            ->max() ?? 0;

        return $this->Nomor.($terakhir + 1);
    }
}
