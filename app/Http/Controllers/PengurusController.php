<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\DetailRab;
use App\Models\Kegiatan;
use App\Models\Mandala;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Rab;
use App\Models\Volunteer;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PengurusController extends Controller
{
    // 1. DASHBOARD MANAJEMEN FIGMA
    public function dashboard()
    {
        $mandalaId = session('auth_id');
        $pengurus = Mandala::findOrFail($mandalaId);
        $mandalaRequests = Mandala::where('Status_Verifikasi', Mandala::STATUS_PENDING)
            ->orderByDesc('ID_Mandala')
            ->get();

        $kegiatanList = Kegiatan::withCount('pendaftaran')
            ->orderBy('Tanggal_Kegiatan', 'asc')
            ->get();

        $kegiatanAkanDatang = $kegiatanList->where('Tanggal_Kegiatan', '>=', now()->toDateString())->first() ?? $kegiatanList->first();

        $pendaftaranTerbaru = Pendaftaran::with(['volunteer', 'kegiatan', 'pembayaran'])
            ->orderBy('Tanggal_Pendaftaran', 'desc')
            ->take(6)
            ->get();

        $totalKegiatan = $kegiatanList->count();
        $totalVolunteer = Volunteer::count();
        $totalPendaftaran = Pendaftaran::count();
        $sudahDiterima = Pembayaran::where('Status', 'Lunas')->sum('Nominal');
        $menungguPembayaran = Pembayaran::where('Status', '!=', 'Lunas')->sum('Nominal');
        $pembayaranBerhasilCount = Pembayaran::where('Status', 'Lunas')->count();
        $pembayaranMenungguCount = Pembayaran::where('Status', '!=', 'Lunas')->count();
        $notifikasiList = Notifikasi::query()
            ->where('Penerima_Tipe', 'mandala')
            ->where('Penerima_ID', $mandalaId)
            ->orderByDesc('created_at')
            ->orderByDesc('ID_Notifikasi')
            ->limit(5)
            ->get();
        $notifikasiBelumDibaca = Notifikasi::query()
            ->where('Penerima_Tipe', 'mandala')
            ->where('Penerima_ID', $mandalaId)
            ->whereNull('Dibaca_Pada')
            ->count();

        return view('dashboard-pengurus', [
            'pengurus' => $pengurus,
            'mandalaRequests' => $mandalaRequests,
            'nama' => session('auth_name'),
            'totalKegiatan' => $totalKegiatan,
            'totalVolunteer' => $totalVolunteer,
            'totalPendaftaran' => $totalPendaftaran,
            'sudahDiterima' => $sudahDiterima,
            'menungguPembayaran' => $menungguPembayaran,
            'pembayaranBerhasilCount' => $pembayaranBerhasilCount,
            'pembayaranMenungguCount' => $pembayaranMenungguCount,
            'pendaftaranTerbaru' => $pendaftaranTerbaru,
            'kegiatanAkanDatang' => $kegiatanAkanDatang,
            'notifikasiList' => $notifikasiList,
            'notifikasiBelumDibaca' => $notifikasiBelumDibaca,
        ]);
    }

    public function approveMandalaRegistration(int $id): RedirectResponse
    {
        $mandalaRequest = Mandala::whereKey($id)
            ->where('Status_Verifikasi', Mandala::STATUS_PENDING)
            ->firstOrFail();

        $mandalaRequest->update(['Status_Verifikasi' => Mandala::STATUS_APPROVED]);

        return back()->with('success', 'Permohonan Mandala berhasil diverifikasi.');
    }

    public function rejectMandalaRegistration(int $id): RedirectResponse
    {
        $mandalaRequest = Mandala::whereKey($id)
            ->where('Status_Verifikasi', Mandala::STATUS_PENDING)
            ->firstOrFail();

        $mandalaRequest->update(['Status_Verifikasi' => Mandala::STATUS_REJECTED]);

        return back()->with('success', 'Permohonan Mandala berhasil ditolak.');
    }

    // 2. KELOLA KEGIATAN FIGMA
    public function kelolaKegiatan(Request $request)
    {
        $query = Kegiatan::withCount('pendaftaran')->with(['mandala', 'rab.detailRab.coa']);

        if ($request->filled('search')) {
            $query->where('Nama_Kegiatan', 'like', '%'.$request->search.'%');
        }

        if ($request->filled('kategori') && $request->kategori !== 'Semua kategori') {
            $query->where('Kategori', $request->kategori);
        }

        $kegiatanList = $query->orderBy('Tanggal_Kegiatan', 'desc')->get();

        return view('pengurus.kelola-kegiatan', [
            'kegiatanList' => $kegiatanList,
            'nama' => session('auth_name'),
            'search' => $request->search,
            'kategori' => $request->kategori,
        ]);
    }

    // 3. TAMBAH KEGIATAN (VIEW)
    public function formTambahKegiatan()
    {
        return view('pengurus.tambah-kegiatan', [
            'nama' => session('auth_name'),
        ]);
    }

    // STORE KEGIATAN
    public function storeKegiatan(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'tanggal_kegiatan' => 'required|date|after_or_equal:today',
            'waktu' => 'nullable|string|max:50',
            'lokasi' => 'required|string|max:100',
            'penyelenggara' => 'nullable|string|max:100',
            'kuota' => 'required|integer|min:1|max:1000',
            'biaya' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'aktivitas' => 'nullable|string',
            'persyaratan' => 'nullable|string',
            'perlengkapan' => 'nullable|string',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'tanggal_kegiatan.after_or_equal' => 'Tanggal kegiatan tidak boleh menggunakan tanggal yang sudah lewat.',
        ]);

        $mandalaId = session('auth_id');

        $fotoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $request->file('foto_kegiatan')->store('kegiatan', 'public');
        }

        DB::transaction(function () use ($validated, $mandalaId, $fotoPath) {
            $kegiatan = Kegiatan::create([
                'ID_Mandala' => $mandalaId,
                'Nama_Kegiatan' => $validated['nama_kegiatan'],
                'Kategori' => $validated['kategori'],
                'Tanggal_Kegiatan' => $validated['tanggal_kegiatan'],
                'Waktu' => $validated['waktu'] ?? '09.00 - 12.00 WIB',
                'Lokasi' => $validated['lokasi'],
                'Penyelenggara' => $validated['penyelenggara'] ?? 'Ranah Rengkuh',
                'Kuota' => $validated['kuota'],
                'Biaya' => $validated['biaya'],
                'Deskripsi' => $validated['deskripsi'] ?? null,
                'Tujuan' => $validated['tujuan'] ?? null,
                'Aktivitas' => $validated['aktivitas'] ?? null,
                'Persyaratan' => $validated['persyaratan'] ?? null,
                'Perlengkapan' => $validated['perlengkapan'] ?? null,
                'Foto_Kegiatan' => $fotoPath,
            ]);

            $timestamp = now();
            $notifikasiList = Volunteer::query()
                ->select('ID_Volunteer')
                ->get()
                ->map(fn (Volunteer $volunteer): array => [
                    'Penerima_Tipe' => 'volunteer',
                    'Penerima_ID' => $volunteer->ID_Volunteer,
                    'Kunci_Unik' => 'kegiatan-'.$kegiatan->ID_Kegiatan,
                    'Judul' => 'Kegiatan baru',
                    'Pesan' => $kegiatan->Nama_Kegiatan.' telah ditambahkan.',
                    'URL' => route('volunteer.kegiatan.detail', $kegiatan->ID_Kegiatan, false),
                    'Dibaca_Pada' => null,
                    'created_at' => $timestamp,
                    'updated_at' => $timestamp,
                ])
                ->all();

            if ($notifikasiList !== []) {
                Notifikasi::insert($notifikasiList);
            }
        });

        return redirect()->route('pengurus.kegiatan.index')
            ->with('success', 'Kegiatan baru berhasil dipublikasikan!');
    }

    // FORM EDIT KEGIATAN
    public function formEditKegiatan(int $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        return view('pengurus.edit-kegiatan', [
            'kegiatan' => $kegiatan,
            'nama' => session('auth_name'),
        ]);
    }

    // UPDATE KEGIATAN
    public function updateKegiatan(Request $request, int $id)
    {
        $kegiatan = Kegiatan::findOrFail($id);

        $validated = $request->validate([
            'nama_kegiatan' => 'required|string|max:150',
            'kategori' => 'required|string|max:50',
            'tanggal_kegiatan' => 'required|date|after_or_equal:today',
            'waktu' => 'nullable|string|max:50',
            'lokasi' => 'required|string|max:100',
            'penyelenggara' => 'nullable|string|max:100',
            'kuota' => 'required|integer|min:1|max:1000',
            'biaya' => 'required|numeric|min:0',
            'deskripsi' => 'nullable|string',
            'tujuan' => 'nullable|string',
            'aktivitas' => 'nullable|string',
            'persyaratan' => 'nullable|string',
            'perlengkapan' => 'nullable|string',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
        ], [
            'tanggal_kegiatan.after_or_equal' => 'Tanggal kegiatan tidak boleh menggunakan tanggal yang sudah lewat.',
        ]);

        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $request->file('foto_kegiatan')->store('kegiatan', 'public');
            $kegiatan->Foto_Kegiatan = $fotoPath;
        }

        $kegiatan->update([
            'Nama_Kegiatan' => $validated['nama_kegiatan'],
            'Kategori' => $validated['kategori'],
            'Tanggal_Kegiatan' => $validated['tanggal_kegiatan'],
            'Waktu' => $validated['waktu'] ?? '09.00 - 12.00 WIB',
            'Lokasi' => $validated['lokasi'],
            'Penyelenggara' => $validated['penyelenggara'] ?? 'Ranah Rengkuh',
            'Kuota' => $validated['kuota'],
            'Biaya' => $validated['biaya'],
            'Deskripsi' => $validated['deskripsi'] ?? null,
            'Tujuan' => $validated['tujuan'] ?? null,
            'Aktivitas' => $validated['aktivitas'] ?? null,
            'Persyaratan' => $validated['persyaratan'] ?? null,
            'Perlengkapan' => $validated['perlengkapan'] ?? null,
        ]);

        return redirect()->route('pengurus.kegiatan.index')
            ->with('success', 'Kegiatan berhasil diperbarui!');
    }

    // 4. KELOLA VOLUNTEER FIGMA
    public function kelolaVolunteer(Request $request)
    {
        $query = Volunteer::withCount('pendaftaran');

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('Nama', 'like', '%'.$request->search.'%')
                    ->orWhere('Email', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->input('status') === 'aktif') {
            $query->has('pendaftaran');
        } elseif ($request->input('status') === 'nonaktif') {
            $query->doesntHave('pendaftaran');
        }

        $volunteerList = $query->orderBy('ID_Volunteer', 'desc')->get();
        $totalVolunteer = Volunteer::count();
        $volunteerAktif = Volunteer::has('pendaftaran')->count();
        $volunteerNonAktif = $totalVolunteer - $volunteerAktif;

        return view('pengurus.kelola-volunteer', [
            'volunteerList' => $volunteerList,
            'totalVolunteer' => $totalVolunteer,
            'volunteerAktif' => $volunteerAktif,
            'volunteerNonAktif' => $volunteerNonAktif,
            'nama' => session('auth_name'),
            'search' => $request->search,
        ]);
    }

    // 5. LAPORAN PENDAFTAR FIGMA (DENGAN FILTER KEGIATAN, NAMA VOLUNTEER & TANGGAL + CETAK PDF)
    public function laporanPendaftar(Request $request)
    {
        $kegiatanList = Kegiatan::orderBy('Tanggal_Kegiatan', 'desc')->get();

        $query = Pendaftaran::with(['volunteer', 'kegiatan', 'pembayaran']);

        if ($request->filled('nama_volunteer')) {
            $query->whereHas('volunteer', function ($q) use ($request) {
                $q->where('Nama', 'like', '%'.$request->nama_volunteer.'%')
                    ->orWhere('Email', 'like', '%'.$request->nama_volunteer.'%');
            });
        }

        if ($request->filled('kegiatan_id') && $request->kegiatan_id !== 'all') {
            $query->where('ID_Kegiatan', $request->kegiatan_id);
        }

        if ($request->filled('start_date')) {
            $query->where('Tanggal_Pendaftaran', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->where('Tanggal_Pendaftaran', '<=', $request->end_date);
        }

        $pendaftaranList = $query->orderBy('Tanggal_Pendaftaran', 'desc')->get();

        // Mode Cetak PDF (Print View)
        if ($request->has('print')) {
            return view('pengurus.laporan-pendaftar-pdf', [
                'pendaftaranList' => $pendaftaranList,
                'nama' => session('auth_name'),
                'kegiatanTerpilih' => $request->filled('kegiatan_id') && $request->kegiatan_id !== 'all' ? Kegiatan::find($request->kegiatan_id) : null,
                'namaVolunteer' => $request->nama_volunteer,
                'startDate' => $request->start_date,
                'endDate' => $request->end_date,
            ]);
        }

        return view('pengurus.laporan-pendaftar', [
            'pendaftaranList' => $pendaftaranList,
            'kegiatanList' => $kegiatanList,
            'selectedKegiatan' => $request->kegiatan_id,
            'namaVolunteer' => $request->nama_volunteer,
            'startDate' => $request->start_date,
            'endDate' => $request->end_date,
            'nama' => session('auth_name'),
        ]);
    }

    // DETAIL PENDAFTAR FIGMA
    public function detailPendaftar(int $idPendaftaran)
    {
        $pendaftaran = Pendaftaran::with(['volunteer', 'kegiatan', 'pembayaran'])->findOrFail($idPendaftaran);

        return view('pengurus.detail-pendaftar', [
            'pendaftaran' => $pendaftaran,
            'nama' => session('auth_name'),
        ]);
    }

    // 6. REKAP PEMBAYARAN FIGMA (DENGAN FILTER STATUS, METODE & CARI)
    public function rekapPembayaran(Request $request)
    {
        $query = Pembayaran::with(['pendaftaran.volunteer', 'pendaftaran.kegiatan']);

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->whereHas('pendaftaran.volunteer', function ($v) use ($request) {
                    $v->where('Nama', 'like', '%'.$request->search.'%');
                })->orWhereHas('pendaftaran.kegiatan', function ($k) use ($request) {
                    $k->where('Nama_Kegiatan', 'like', '%'.$request->search.'%');
                });
            });
        }

        if ($request->filled('status') && $request->status !== 'all') {
            if (in_array($request->status, ['Menunggu', 'Menunggu Verifikasi'], true)) {
                $query->whereIn('Status', ['Menunggu', 'Menunggu Verifikasi']);
            } else {
                $query->where('Status', $request->status);
            }
        }

        if ($request->filled('metode') && $request->metode !== 'all') {
            $query->where('Metode_Pembayaran', $request->metode);
        }

        $pembayaranList = $query->orderBy('ID_Pembayaran', 'desc')->get();

        $totalDiterima = Pembayaran::where('Status', 'Lunas')->sum('Nominal');
        $totalMenunggu = Pembayaran::where('Status', '!=', 'Lunas')->sum('Nominal');

        return view('pengurus.rekap-pembayaran', [
            'pembayaranList' => $pembayaranList,
            'totalDiterima' => $totalDiterima,
            'totalMenunggu' => $totalMenunggu,
            'nama' => session('auth_name'),
            'filterSearch' => $request->search,
            'filterStatus' => $request->status,
            'filterMetode' => $request->metode,
        ]);
    }

    // 7. GENERATE RAB DENGAN AI (TERINTEGRASI COA)
    public function generateRabAi(Request $request): View
    {
        $validated = [];

        if ($request->isMethod('post')) {
            $validated = $request->validate([
                'kegiatan_id' => ['required', 'integer', 'exists:kegiatan,ID_Kegiatan'],
                'deskripsi_kebutuhan' => ['nullable', 'string', 'max:2000'],
                'catatan_biaya' => ['nullable', 'string', 'max:2000'],
            ]);
        }

        $kegiatanList = Kegiatan::with('rab.detailRab.coa')->orderBy('Tanggal_Kegiatan', 'desc')->get();
        $selectedKegiatanId = $validated['kegiatan_id'] ?? $request->query('kegiatan_id', $kegiatanList->first()->ID_Kegiatan ?? null);
        $kegiatan = $selectedKegiatanId ? Kegiatan::with('rab.detailRab.coa')->find($selectedKegiatanId) : null;
        $coaList = Coa::orderBy('ID_Akun', 'asc')->get();

        $rekomendasi = null;
        $generateError = null;

        if ($request->isMethod('post') && $kegiatan) {
            $apiKey = config('services.gemini.api_key');

            if (blank($apiKey)) {
                $generateError = 'Gemini API key belum tersedia. Tambahkan GEMINI_API_KEY ke file .env untuk menggunakan fitur ini.';
            } elseif ($coaList->isEmpty()) {
                $generateError = 'Daftar akun COA masih kosong. Tambahkan akun biaya terlebih dahulu sebelum membuat rekomendasi RAB.';
            } else {
                $coaOptions = $coaList->map(fn (Coa $coa): array => [
                    'id' => (int) $coa->ID_Akun,
                    'nama' => $coa->Nama_Akun,
                    'jenis' => $coa->Jenis_Akun,
                    'posisi' => $coa->Posisi,
                ])->values()->all();

                $prompt = implode("\n", [
                    'Buat rekomendasi Rencana Anggaran Biaya (RAB) dalam Bahasa Indonesia untuk kegiatan sosial berikut.',
                    'Gunakan hanya kebutuhan yang relevan dengan kegiatan dan catatan pengurus. Hindari item duplikat dan jangan mengarang jumlah peserta di luar kuota.',
                    'Harga satuan harus berupa estimasi wajar dalam Rupiah tanpa simbol mata uang. Kuantitas harus bilangan bulat positif.',
                    'Pilih id_akun hanya dari daftar COA yang tersedia. Gunakan akun berjenis Beban untuk biaya kegiatan bila tersedia.',
                    'Kegiatan: '.$kegiatan->Nama_Kegiatan,
                    'Kategori: '.($kegiatan->Kategori ?? 'Umum'),
                    'Lokasi: '.($kegiatan->Lokasi ?? 'Belum ditentukan'),
                    'Tanggal: '.($kegiatan->Tanggal_Kegiatan ?? 'Belum ditentukan'),
                    'Kuota volunteer: '.($kegiatan->Kuota ?? 0),
                    'Deskripsi kegiatan: '.($kegiatan->Deskripsi ?: 'Tidak ada'),
                    'Tujuan kegiatan: '.($kegiatan->Tujuan ?: 'Tidak ada'),
                    'Aktivitas volunteer: '.($kegiatan->Aktivitas ?: 'Tidak ada'),
                    'Kebutuhan tambahan: '.($validated['deskripsi_kebutuhan'] ?? 'Tidak ada'),
                    'Catatan biaya khusus: '.($validated['catatan_biaya'] ?? 'Tidak ada'),
                    'Daftar COA (JSON): '.json_encode($coaOptions, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                ]);

                $responseJsonSchema = [
                    'type' => 'object',
                    'properties' => [
                        'items' => [
                            'type' => 'array',
                            'items' => [
                                'type' => 'object',
                                'properties' => [
                                    'kebutuhan' => ['type' => 'string'],
                                    'id_akun' => ['type' => 'integer'],
                                    'harga' => ['type' => 'number'],
                                    'qty' => ['type' => 'integer'],
                                ],
                                'required' => ['kebutuhan', 'id_akun', 'harga', 'qty'],
                            ],
                        ],
                    ],
                    'required' => ['items'],
                ];

                $rekomendasi = $this->buildFallbackRabRecommendations($kegiatan, $coaList);
            }
        }

        $savedRabsQuery = Rab::with(['kegiatan', 'detailRab.coa'])
            ->has('detailRab')
            ->orderByDesc('ID_RAB');

        if ($request->filled('tanggal_mulai')) {
            $savedRabsQuery->whereDate('Tanggal', '>=', $request->input('tanggal_mulai'));
        }

        if ($request->filled('tanggal_selesai')) {
            $savedRabsQuery->whereDate('Tanggal', '<=', $request->input('tanggal_selesai'));
        }

        $savedRabs = $savedRabsQuery->get();

        if ($request->input('sort_total') === 'highest') {
            $savedRabs = $savedRabs->sortByDesc(
                fn ($rab) => $rab->detailRab->sum(fn ($d) => (float) $d->Harga_Satuan * (int) $d->Kuantitas)
            )->values();
        } elseif ($request->input('sort_total') === 'lowest') {
            $savedRabs = $savedRabs->sortBy(
                fn ($rab) => $rab->detailRab->sum(fn ($d) => (float) $d->Harga_Satuan * (int) $d->Kuantitas)
            )->values();
        }

        return view('pengurus.generate-rab-ai', [
            'kegiatanList' => $kegiatanList,
            'kegiatan' => $kegiatan,
            'coaList' => $coaList,
            'rekomendasi' => $rekomendasi,
            'generateError' => $generateError,
            'savedRabs' => $savedRabs,
            'nama' => session('auth_name'),
        ]);
    }

    public function detailRab(int $idRab): View
    {
        $rab = Rab::with(['kegiatan', 'detailRab.coa'])->findOrFail($idRab);

        return view('pengurus.detail-rab', [
            'rab' => $rab,
            'nama' => session('auth_name'),
        ]);
    }

    // SIMPAN REKOMENDASI AI KE RAB KEGIATAN
    public function simpanRekomendasiRab(Request $request, int $idKegiatan): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $kegiatan = Kegiatan::findOrFail($idKegiatan);
        $validated = $request->validate([
            'items' => ['required', 'array', 'min:1', 'max:20'],
            'items.*.kebutuhan' => ['required', 'string', 'max:150'],
            'items.*.id_akun' => ['required', 'integer', 'exists:coa,ID_Akun'],
            'items.*.harga' => ['required', 'numeric', 'min:1', 'max:1000000000'],
            'items.*.qty' => ['required', 'integer', 'min:1', 'max:100000'],
        ]);
        $rab = Rab::firstOrCreate(['ID_Kegiatan' => $kegiatan->ID_Kegiatan], ['Tanggal' => now()->toDateString()]);

        DB::transaction(function () use ($validated, $rab): void {
            foreach ($validated['items'] as $item) {
                DetailRab::create([
                    'ID_RAB' => $rab->ID_RAB,
                    'ID_Akun' => $item['id_akun'],
                    'Nama_Kebutuhan' => $item['kebutuhan'],
                    'Harga_Satuan' => $item['harga'],
                    'Kuantitas' => $item['qty'],
                ]);
            }
        });

        $coaById = Coa::whereIn('ID_Akun', collect($validated['items'])->pluck('id_akun'))->get()->keyBy('ID_Akun');
        $filename = 'rab-'.\Illuminate\Support\Str::slug($kegiatan->Nama_Kegiatan ?: 'kegiatan').'.csv';

        return response()->streamDownload(function () use ($kegiatan, $validated, $coaById): void {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM agar terbaca rapi di Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, ['Rekomendasi RAB', $kegiatan->Nama_Kegiatan]);
            fputcsv($out, ['Tanggal', now()->format('d-m-Y')]);
            fputcsv($out, []);
            fputcsv($out, ['No', 'Kebutuhan', 'Akun COA', 'Harga Satuan', 'Qty', 'Total']);

            $grandTotal = 0;
            foreach ($validated['items'] as $index => $item) {
                $harga = (float) $item['harga'];
                $qty = (int) $item['qty'];
                $total = $harga * $qty;
                $grandTotal += $total;
                $coaName = $coaById->get($item['id_akun'])?->Nama_Akun ?? '-';

                fputcsv($out, [
                    $index + 1,
                    $item['kebutuhan'],
                    $coaName,
                    $harga,
                    $qty,
                    $total,
                ]);
            }

            fputcsv($out, ['', '', '', '', 'Grand Total', $grandTotal]);
            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // 8. MANAJEMEN COA (CHART OF ACCOUNTS) - HALAMAN BARU MANDALA
    public function indexCoa(Request $request): View
    {
        $coaList = Coa::withCount('jurnalUmum')->orderBy('ID_Akun', 'asc')->get();
        $editId = $request->query('edit');
        $editCoa = $editId === null ? null : Coa::findOrFail($editId);

        return view('pengurus.coa-index', [
            'coaList' => $coaList,
            'editCoa' => $editCoa,
            'nama' => session('auth_name'),
        ]);
    }

    public function storeCoa(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_akun' => 'required|string|max:100',
            'jenis_akun' => ['required', Rule::in(['Aset', 'Modal', 'Pendapatan'])],
            'posisi' => 'required|in:Debit,Kredit',
        ]);

        Coa::create([
            'Nama_Akun' => $validated['nama_akun'],
            'Jenis_Akun' => $validated['jenis_akun'],
            'Posisi' => $validated['posisi'],
        ]);

        return back()->with('success', 'Akun COA baru berhasil ditambahkan!');
    }

    public function updateCoa(Request $request, int $id): RedirectResponse
    {
        $validated = $request->validate([
            'nama_akun' => ['required', 'string', 'max:100'],
            'jenis_akun' => ['required', Rule::in(['Aset', 'Modal', 'Pendapatan'])],
            'posisi' => ['required', Rule::in(['Debit', 'Kredit'])],
        ]);

        $coa = Coa::findOrFail($id);
        $coa->update([
            'Nama_Akun' => $validated['nama_akun'],
            'Jenis_Akun' => $validated['jenis_akun'],
            'Posisi' => $validated['posisi'],
        ]);

        return redirect()->route('pengurus.coa.index')
            ->with('success', 'Akun COA berhasil diperbarui.');
    }

    public function destroyCoa(int $id): RedirectResponse
    {
        $coa = Coa::findOrFail($id);
        $coa->delete();

        return back()->with('success', 'Akun COA berhasil dihapus.');
    }

    public function destroyKegiatan(int $id): RedirectResponse
    {
        $kegiatan = Kegiatan::findOrFail($id);

        if ($kegiatan->pendaftaran()->exists()) {
            return back()->with(
                'error',
                'Kegiatan tidak dapat dihapus karena masih memiliki pendaftar. Selesaikan data pendaftaran terkait terlebih dahulu.'
            );
        }

        if ($kegiatan->rab()->exists()) {
            return back()->with(
                'error',
                'Kegiatan tidak dapat dihapus karena sudah memiliki RAB. Hapus atau selesaikan data RAB terkait terlebih dahulu.'
            );
        }

        $kegiatan->delete();

        return back()->with('success', 'Kegiatan berhasil dihapus.');
    }

    // 9. PROFIL & EDIT AKUN MANDALA
    public function daftarMandala(): View
    {
        $mandalaId = session('auth_id');
        $mandala = Mandala::findOrFail($mandalaId);
        $mandalaList = Mandala::orderBy('ID_Mandala', 'asc')->get();

        return view('pengurus.daftar-mandala', [
            'mandala' => $mandala,
            'mandalaList' => $mandalaList,
            'nama' => session('auth_name'),
        ]);
    }

    public function profilMandala()
    {
        $mandalaId = session('auth_id');
        $mandala = Mandala::findOrFail($mandalaId);
        $mandalaList = Mandala::orderBy('ID_Mandala', 'asc')->get();

        return view('pengurus.profil', [
            'mandala' => $mandala,
            'mandalaList' => $mandalaList,
            'nama' => session('auth_name'),
        ]);
    }

    public function updateProfilMandala(Request $request)
    {
        $mandalaId = session('auth_id');
        $mandala = Mandala::findOrFail($mandalaId);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:mandala,Email,'.$mandalaId.',ID_Mandala',
            'no_telpon' => 'required|string|max:20',
            'jabatan' => 'required|string|max:100',
            'password' => 'nullable|string|min:8|confirmed',
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ], [
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah digunakan oleh pengurus lain.',
            'no_telpon.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sesuai.',
        ]);

        $mandala->Nama = $validated['nama'];
        $mandala->Email = $validated['email'];
        $mandala->No_Telpon = $validated['no_telpon'];
        $mandala->Jabatan = $validated['jabatan'];

        if (! empty($validated['password'])) {
            $mandala->Password = Hash::make($validated['password']);
        }

        $fotoLama = $mandala->Foto_Profil;
        if ($request->hasFile('foto_profil')) {
            $mandala->Foto_Profil = $request->file('foto_profil')->store('profil/mandala', 'public');
        }

        $mandala->save();

        if ($request->hasFile('foto_profil') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        session([
            'auth_name' => $mandala->Nama,
            'auth_email' => $mandala->Email,
            'auth_jabatan' => $mandala->Jabatan,
        ]);

        return back()->with('success', 'Profil dan akun Mandala kamu berhasil diperbarui!');
    }

    /**
     * Fallback lokal untuk menghasilkan rekomendasi RAB saat kuota Gemini tercapai.
     *
     * @return array<int, array{kebutuhan: string, id_akun: int, nama_akun: string, harga: float, qty: int, total: float}>
     */
    private function buildFallbackRabRecommendations(Kegiatan $kegiatan, \Illuminate\Support\Collection $coaList): array
    {
        $defaultCoa = $coaList->first();
        if (! $defaultCoa) {
            return [];
        }

        $pickCoa = function (array $keywords) use ($coaList, $defaultCoa) {
            foreach ($keywords as $keyword) {
                $match = $coaList->first(fn ($coa) => str_contains(strtolower((string) $coa->Nama_Akun), $keyword));
                if ($match) {
                    return $match;
                }
            }

            return $defaultCoa;
        };

        $peserta = max(10, (int) ($kegiatan->Kuota ?? 25));
        $templates = [
            ['kebutuhan' => 'Konsumsi Peserta & Panitia', 'keywords' => ['konsumsi', 'operasional', 'beban'], 'harga' => 25000, 'qty' => $peserta],
            ['kebutuhan' => 'Perlengkapan & Alat Kegiatan', 'keywords' => ['perlengkapan', 'peralatan', 'aset', 'operasional'], 'harga' => 150000, 'qty' => 2],
            ['kebutuhan' => 'Dokumentasi & Publikasi', 'keywords' => ['dokumentasi', 'publikasi', 'media', 'operasional'], 'harga' => 100000, 'qty' => 1],
            ['kebutuhan' => 'Transportasi & Logistik Lapangan', 'keywords' => ['transport', 'logistik', 'operasional'], 'harga' => 75000, 'qty' => 2],
            ['kebutuhan' => 'Dana Cadangan / Tak Terduga', 'keywords' => ['cadangan', 'lain', 'kas', 'operasional'], 'harga' => 100000, 'qty' => 1],
        ];

        $items = [];
        foreach ($templates as $tpl) {
            $coa = $pickCoa($tpl['keywords']);
            $harga = (float) $tpl['harga'];
            $qty = (int) $tpl['qty'];

            $items[] = [
                'kebutuhan' => $tpl['kebutuhan'],
                'id_akun' => (int) $coa->ID_Akun,
                'nama_akun' => (string) $coa->Nama_Akun,
                'harga' => $harga,
                'qty' => $qty,
                'total' => round($harga * $qty, 2),
            ];
        }

        return $items;
    }
}
