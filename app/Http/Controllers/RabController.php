<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\DetailRab;
use App\Models\Kegiatan;
use App\Models\Rab;
use App\Services\RabAiService;
use App\Services\RabExcelService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RabController extends Controller
{
    public function index(Request $request, RabAiService $rabAi): View
    {
        $filter = $request->validate([
            'kegiatan_id' => [$request->isMethod('post') ? 'required' : 'nullable', 'integer', 'exists:kegiatan,ID_Kegiatan'],
            'deskripsi_kebutuhan' => ['nullable', 'string', 'max:2000'],
            'catatan_biaya' => ['nullable', 'string', 'max:2000'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'filter_kegiatan' => ['nullable', 'integer'],
            'urutan' => ['nullable', 'in:terbaru,tertinggi,terendah'],
        ]);

        $kegiatanList = Kegiatan::withCount('pendaftaran')->orderByDesc('Tanggal_Kegiatan')->get();
        $kegiatan = $kegiatanList->firstWhere('ID_Kegiatan', $filter['kegiatan_id'] ?? null) ?? $kegiatanList->first();
        $coaList = Coa::urutAkun()->get();
        $hasil = null;
        $kesalahan = null;

        if ($request->isMethod('post')) {
            if ($coaList->isEmpty()) {
                $kesalahan = 'Daftar akun COA masih kosong. Tambahkan akun beban terlebih dahulu.';
            } else {
                $hasil = $rabAi->buat($kegiatan, $coaList, trim($filter['deskripsi_kebutuhan'] ?? ''), trim($filter['catatan_biaya'] ?? ''));
            }

            if ($hasil) {
                return view('pengurus.hasil-rab', [
                    'rab' => null,
                    'kegiatan' => $kegiatan,
                    'coaList' => $coaList,
                    'items' => $hasil['items'],
                    'pesan' => $hasil['pesan'],
                    'hasil' => $hasil,
                    'catatan' => $filter['catatan_biaya'] ?? '',
                    'nama' => session('auth_name'),
                ]);
            }
        }

        $total = '(select coalesce(sum(Harga_Satuan * Kuantitas), 0) from detail_rab where detail_rab.ID_RAB = rab.ID_RAB)';
        $rabTersimpan = Rab::query()
            ->select('rab.*')->selectRaw("{$total} as total_anggaran")
            ->with('kegiatan')->withCount('detailRab')->has('detailRab')
            ->when($filter['tanggal_mulai'] ?? null, fn ($query, $tanggal) => $query->whereDate('Tanggal', '>=', $tanggal))
            ->when($filter['tanggal_selesai'] ?? null, fn ($query, $tanggal) => $query->whereDate('Tanggal', '<=', $tanggal))
            ->when($filter['filter_kegiatan'] ?? null, fn ($query, $id) => $query->where('ID_Kegiatan', $id))
            ->when(($filter['urutan'] ?? '') === 'tertinggi', fn ($query) => $query->orderByDesc('total_anggaran'))
            ->when(($filter['urutan'] ?? '') === 'terendah', fn ($query) => $query->orderBy('total_anggaran'))
            ->orderByDesc('ID_RAB')
            ->paginate(10)
            ->withPath(route('pengurus.generate.rab.ai'))
            ->appends($request->only(['tanggal_mulai', 'tanggal_selesai', 'filter_kegiatan', 'urutan']))
            ->fragment('daftar-rab');

        return view('pengurus.generate-rab-ai', [
            'kegiatanList' => $kegiatanList,
            'kegiatan' => $kegiatan,
            'coaList' => $coaList,
            'kesalahan' => $kesalahan,
            'deskripsi' => $request->isMethod('post') ? ($filter['deskripsi_kebutuhan'] ?? '') : ($kegiatan?->Deskripsi ?? ''),
            'catatan' => $filter['catatan_biaya'] ?? '',
            'rabTersimpan' => $rabTersimpan,
            'filter' => $filter,
            'nama' => session('auth_name'),
        ]);
    }

    public function simpan(Request $request, int $idKegiatan): RedirectResponse
    {
        $kegiatan = Kegiatan::findOrFail($idKegiatan);
        $items = $this->validasiItem($request);

        // Setiap penyimpanan menjadi RAB baru, sehingga item tidak menumpuk di RAB lama.
        DB::transaction(function () use ($kegiatan, $items): void {
            $rab = Rab::create(['ID_Kegiatan' => $kegiatan->ID_Kegiatan, 'Tanggal' => today()]);
            $rab->detailRab()->createMany($items);
        });

        return redirect()->to(route('pengurus.generate.rab.ai', ['kegiatan_id' => $kegiatan->ID_Kegiatan]).'#daftar-rab')
            ->with('success', 'RAB untuk '.$kegiatan->Nama_Kegiatan.' berhasil disimpan. Unduh Excel atau PDF dari daftar di bawah.');
    }

    public function show(int $idRab): View
    {
        return view('pengurus.detail-rab', [
            'rab' => Rab::with(['kegiatan', 'detailRab.coa'])->findOrFail($idRab),
            'nama' => session('auth_name'),
        ]);
    }

    public function edit(int $idRab): View
    {
        $rab = Rab::with(['kegiatan', 'detailRab'])->findOrFail($idRab);

        return view('pengurus.hasil-rab', [
            'rab' => $rab,
            'kegiatan' => $rab->kegiatan,
            'coaList' => Coa::urutAkun()->get(),
            'items' => old('items', $rab->detailRab->map(fn (DetailRab $detail): array => [
                'kebutuhan' => $detail->Nama_Kebutuhan,
                'id_akun' => $detail->ID_Akun,
                'harga' => (float) $detail->Harga_Satuan,
                'qty' => $detail->Kuantitas,
            ])->all()),
            'pesan' => null,
            'nama' => session('auth_name'),
        ]);
    }

    public function update(Request $request, int $idRab): RedirectResponse
    {
        $rab = Rab::findOrFail($idRab);
        $items = $this->validasiItem($request);

        DB::transaction(function () use ($rab, $items): void {
            $rab->detailRab()->delete();
            $rab->detailRab()->createMany($items);
        });

        return redirect()->route('pengurus.rab.detail', $rab->ID_RAB)->with('success', 'Perubahan RAB berhasil disimpan.');
    }

    /** @return array<int, array<string, mixed>> */
    private function validasiItem(Request $request): array
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.kebutuhan' => ['required', 'string', 'max:150'],
            'items.*.id_akun' => ['required', 'integer', 'exists:coa,ID_Akun'],
            'items.*.harga' => ['required', 'numeric', 'min:1', 'max:1000000000'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);

        return array_map(fn (array $item): array => [
            'ID_Akun' => $item['id_akun'],
            'Nama_Kebutuhan' => $item['kebutuhan'],
            'Harga_Satuan' => $item['harga'],
            'Kuantitas' => $item['qty'],
        ], array_values($data['items']));
    }

    public function excel(int $idRab, RabExcelService $excel): Response
    {
        $rab = Rab::with('kegiatan')->findOrFail($idRab);

        return response($excel->buat($rab), 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="rab-'.$rab->ID_RAB.'-'.Str::slug($rab->kegiatan?->Nama_Kegiatan ?? 'kegiatan').'.xlsx"',
        ]);
    }

    public function pdf(int $idRab): View
    {
        return view('pengurus.rab-pdf', [
            'rab' => Rab::with(['kegiatan', 'detailRab.coa'])->findOrFail($idRab),
            'nama' => session('auth_name'),
        ]);
    }
}
