<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Http\RedirectResponse;

class NotifikasiController extends Controller
{
    public function buka(int $idNotifikasi): RedirectResponse
    {
        $notifikasi = Notifikasi::query()
            ->where('Penerima_Tipe', session('auth_role'))
            ->where('Penerima_ID', session('auth_id'))
            ->findOrFail($idNotifikasi);

        if ($notifikasi->Dibaca_Pada === null) {
            $notifikasi->update(['Dibaca_Pada' => now()]);
        }

        return redirect()->to($notifikasi->URL);
    }
}
