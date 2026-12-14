<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Mandala extends Model
{
    public const STATUS_PENDING = 'Menunggu';

    public const STATUS_APPROVED = 'Disetujui';

    public const STATUS_REJECTED = 'Ditolak';

    protected $table = 'mandala';

    protected $primaryKey = 'ID_Mandala';

    public $incrementing = true;

    protected $keyType = 'int';

    public $timestamps = false;

    protected $fillable = [
        'Nama',
        'Email',
        'Password',
        'Jabatan',
        'No_Telpon',
        'Foto_Profil',
        'Status_Verifikasi',
    ];

    protected $hidden = [
        'Password',
    ];

    public function kegiatan(): HasMany
    {
        return $this->hasMany(
            Kegiatan::class,
            'ID_Mandala',
            'ID_Mandala'
        );
    }
}
