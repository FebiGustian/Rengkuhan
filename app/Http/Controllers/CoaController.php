<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\DetailRab;
use App\Models\KlasifikasiAkun;
use App\Models\TransaksiLain;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CoaController extends Controller
{
    public function index(Request $request): View
    {
        return view('pengurus.coa-index', [
            'akunPerJenis' => Coa::with('klasifikasi')->urutAkun()->get()->groupBy('Jenis_Akun'),
            'klasifikasiList' => KlasifikasiAkun::with('akun')->orderBy('Nomor')->get(),
            'editCoa' => $request->query('edit') ? Coa::findOrFail($request->query('edit')) : null,
            'nama' => session('auth_name'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Coa::create($this->dataAkun($request));

        return redirect()->route('pengurus.coa.index')->with('success', 'Akun COA baru berhasil ditambahkan.');
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $coa = Coa::findOrFail($id);
        $coa->update($this->dataAkun($request, $coa));

        return redirect()->route('pengurus.coa.index')->with('success', 'Akun COA berhasil diperbarui.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $coa = Coa::findOrFail($id);
        $dipakai = $coa->Peran
            || $coa->jurnalUmum()->exists()
            || DetailRab::where('ID_Akun', $id)->exists()
            || TransaksiLain::where('ID_Akun', $id)->orWhere('ID_Akun_Debit', $id)->orWhere('ID_Akun_Kredit', $id)->exists();

        if ($dipakai) {
            return back()->with('error', "Akun {$coa->label} tidak dapat dihapus karena masih dipakai di RAB, transaksi, atau jurnal.");
        }

        $coa->delete();

        return redirect()->route('pengurus.coa.index')->with('success', 'Akun COA berhasil dihapus.');
    }

    public function storeKlasifikasi(Request $request): RedirectResponse
    {
        $data = $request->validateWithBag('klasifikasi', [
            'jenis' => ['required', Rule::in(array_keys(KlasifikasiAkun::JENIS))],
            'nama' => ['required', 'string', 'max:100'],
            'nomor' => ['required', 'digits:2', 'unique:klasifikasi_akun,Nomor', 'starts_with:'.(KlasifikasiAkun::JENIS[$request->input('jenis')] ?? '')],
        ], ['nomor.starts_with' => 'Nomor klasifikasi untuk jenis ini harus diawali angka :values.']);

        KlasifikasiAkun::create(['Jenis' => $data['jenis'], 'Nama' => $data['nama'], 'Nomor' => $data['nomor']]);

        return redirect()->route('pengurus.coa.index')->with('success', 'Klasifikasi akun berhasil ditambahkan.');
    }

    public function destroyKlasifikasi(int $id): RedirectResponse
    {
        $klasifikasi = KlasifikasiAkun::findOrFail($id);

        if ($klasifikasi->akun()->exists()) {
            return back()->with('error', 'Klasifikasi tidak dapat dihapus karena masih memiliki akun.');
        }

        $klasifikasi->delete();

        return redirect()->route('pengurus.coa.index')->with('success', 'Klasifikasi akun berhasil dihapus.');
    }

    /** @return array<string, mixed> */
    private function dataAkun(Request $request, ?Coa $coa = null): array
    {
        $klasifikasi = KlasifikasiAkun::find($request->input('id_klasifikasi'));
        $data = $request->validate([
            'id_klasifikasi' => ['required', 'integer', 'exists:klasifikasi_akun,ID_Klasifikasi'],
            'nama_akun' => ['required', 'string', 'max:100'],
            'no_akun' => [
                'nullable', 'max:10',
                'regex:/^'.($klasifikasi?->Nomor ?? '\d\d').'[1-9]\d*$/',
                Rule::unique('coa', 'No_Akun')->ignore($coa?->ID_Akun, 'ID_Akun'),
            ],
        ], ['no_akun.regex' => 'Nomor akun harus diawali '.($klasifikasi?->Nomor ?? 'nomor klasifikasi').', lalu nomor urut. Contoh: '.($klasifikasi?->Nomor ?? '11').'1.']);

        return [
            'ID_Klasifikasi' => $klasifikasi->ID_Klasifikasi,
            'Jenis_Akun' => $klasifikasi->Jenis,
            'Nama_Akun' => $data['nama_akun'],
            'No_Akun' => $data['no_akun'] ?? $klasifikasi->nomorAkunBerikutnya(),
        ];
    }
}
