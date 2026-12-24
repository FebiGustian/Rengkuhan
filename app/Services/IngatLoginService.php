<?php

namespace App\Services;

use App\Models\LoginToken;
use App\Models\Mandala;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;

class IngatLoginService
{
    public const COOKIE = 'aksiara_ingat';

    public const DURASI_HARI = 14;

    public function isiSesi(string $role, Mandala|Volunteer $pengguna): void
    {
        session([
            'auth_role' => $role,
            'auth_id' => $pengguna->getKey(),
            'auth_name' => $pengguna->Nama,
            'auth_email' => $pengguna->Email,
            'auth_jabatan' => $role === 'mandala' ? ($pengguna->Jabatan ?? 'Mandala') : 'Volunteer',
        ]);
    }

    public function ingat(string $role, Mandala|Volunteer $pengguna): void
    {
        LoginToken::where('Kedaluwarsa_Pada', '<', now())->delete();

        $token = Str::random(64);
        LoginToken::create([
            'Tipe' => $role,
            'Pengguna_ID' => $pengguna->getKey(),
            'Token_Hash' => hash('sha256', $token),
            'Kedaluwarsa_Pada' => now()->addDays(self::DURASI_HARI),
        ]);

        Cookie::queue(Cookie::make(self::COOKIE, $token, self::DURASI_HARI * 24 * 60, httpOnly: true, sameSite: 'lax'));
    }

    /** Mengisi ulang sesi dari cookie "Ingat saya" jika token masih berlaku. */
    public function pulihkan(Request $request): void
    {
        $token = $request->cookie(self::COOKIE);
        if (! is_string($token) || $token === '') {
            return;
        }

        $data = LoginToken::where('Token_Hash', hash('sha256', $token))
            ->where('Kedaluwarsa_Pada', '>', now())
            ->first();
        $pengguna = match ($data?->Tipe) {
            'mandala' => Mandala::find($data->Pengguna_ID),
            'volunteer' => Volunteer::find($data->Pengguna_ID),
            default => null,
        };

        if (! $pengguna || ($pengguna instanceof Mandala && ! $pengguna->bolehMasuk())) {
            Cookie::queue(Cookie::forget(self::COOKIE));

            return;
        }

        $request->session()->regenerate();
        $this->isiSesi($data->Tipe, $pengguna);
    }

    public function lupakan(Request $request): void
    {
        $token = $request->cookie(self::COOKIE);
        if (is_string($token) && $token !== '') {
            LoginToken::where('Token_Hash', hash('sha256', $token))->delete();
        }

        Cookie::queue(Cookie::forget(self::COOKIE));
    }

    public function cabutSemua(string $role, int $idPengguna): void
    {
        LoginToken::where('Tipe', $role)->where('Pengguna_ID', $idPengguna)->delete();
    }
}
