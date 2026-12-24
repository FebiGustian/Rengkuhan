<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Services\JurnalUmumService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class JurnalUmumController extends Controller
{
    private const PER_HALAMAN = 10;

    public function index(Request $request, JurnalUmumService $jurnalUmum): View
    {
        $filter = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'sumber' => ['nullable', Rule::in(['pembayaran', 'transaksi'])],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $semua = $jurnalUmum->susun($filter);
        $halaman = LengthAwarePaginator::resolveCurrentPage();

        return view('pengurus.jurnal-umum', [
            'jurnalList' => new LengthAwarePaginator(
                $semua->forPage($halaman, self::PER_HALAMAN), $semua->count(), self::PER_HALAMAN, $halaman,
                ['path' => $request->url(), 'query' => $request->query()],
            ),
            'total' => $semua->sum('nominal'),
            'akunPembayaran' => $jurnalUmum->akunPembayaran(),
            'coaList' => Coa::urutAkun()->get(),
            'filter' => $filter,
            'nama' => session('auth_name'),
        ]);
    }

    public function simpanAkunPembayaran(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'id_akun_debit' => ['required', 'integer', 'exists:coa,ID_Akun', 'different:id_akun_kredit'],
            'id_akun_kredit' => ['required', 'integer', 'exists:coa,ID_Akun'],
        ]);

        DB::transaction(function () use ($data): void {
            Coa::whereNotNull('Peran')->update(['Peran' => null]);
            Coa::whereKey($data['id_akun_debit'])->update(['Peran' => 'kas_pembayaran']);
            Coa::whereKey($data['id_akun_kredit'])->update(['Peran' => 'pendapatan_pembayaran']);
        });

        return back()->with('success', 'Akun jurnal pembayaran volunteer berhasil disimpan.');
    }
}
