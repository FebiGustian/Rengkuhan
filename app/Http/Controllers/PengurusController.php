<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Mandala;
use App\Models\Notifikasi;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Rab;
use App\Models\Volunteer;
use App\Services\IngatLoginService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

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
        $filter = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'kategori' => ['nullable', 'string', 'max:50'],
            'kegiatan_id' => ['nullable', 'integer'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        $kegiatanList = Kegiatan::withCount('pendaftaran')
            ->when($filter['search'] ?? null, fn ($query, $kata) => $query->where('Nama_Kegiatan', 'like', '%'.$kata.'%'))
            ->when($filter['kategori'] ?? null, fn ($query, $program) => $query->where('Kategori', $program))
            ->when($filter['kegiatan_id'] ?? null, fn ($query, $id) => $query->whereKey($id))
            ->when($filter['tanggal_mulai'] ?? null, fn ($query, $tanggal) => $query->whereDate('Tanggal_Kegiatan', '>=', $tanggal))
            ->when($filter['tanggal_selesai'] ?? null, fn ($query, $tanggal) => $query->whereDate('Tanggal_Kegiatan', '<=', $tanggal))
            ->orderByDesc('Tanggal_Kegiatan')
            ->orderByDesc('ID_Kegiatan')
            ->paginate(5)
            ->withQueryString();

        return view('pengurus.kelola-kegiatan', [
            'kegiatanList' => $kegiatanList,
            'semuaKegiatan' => Kegiatan::orderBy('Nama_Kegiatan')->get(['ID_Kegiatan', 'Nama_Kegiatan']),
            'programList' => Kegiatan::daftarProgram(),
            'filter' => $filter,
            'nama' => session('auth_name'),
        ]);
    }

    public function detailKegiatan(int $id): View
    {
        return view('pengurus.detail-kegiatan', [
            'kegiatan' => Kegiatan::with(['mandala', 'pendaftaran.volunteer', 'pendaftaran.pembayaran'])->findOrFail($id),
            'rabList' => Rab::with('detailRab')->has('detailRab')->where('ID_Kegiatan', $id)->orderByDesc('ID_RAB')->get(),
            'nama' => session('auth_name'),
        ]);
    }

    // 3. TAMBAH KEGIATAN (VIEW)
    public function formTambahKegiatan()
    {
        return view('pengurus.tambah-kegiatan', [
            'programList' => Kegiatan::daftarProgram(),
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
            'programList' => Kegiatan::daftarProgram(),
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
            'tanggal_kegiatan' => $request->date('tanggal_kegiatan')?->isSameDay($kegiatan->Tanggal_Kegiatan) ? 'required|date' : 'required|date|after_or_equal:today',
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
                    ->orWhere('Nama_Panggilan', 'like', '%'.$request->search.'%')
                    ->orWhere('Email', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->input('status') === 'aktif') {
            $query->has('pendaftaran');
        } elseif ($request->input('status') === 'nonaktif') {
            $query->doesntHave('pendaftaran');
        }

        $volunteerList = $query->orderBy('ID_Volunteer', 'desc')->paginate(10)->withQueryString();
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

    public function detailVolunteer(int $id): View
    {
        return view('pengurus.detail-volunteer', [
            'volunteer' => Volunteer::with(['pendaftaran' => fn ($query) => $query->with(['kegiatan', 'pembayaran'])->orderByDesc('Tanggal_Pendaftaran')])->findOrFail($id),
            'nama' => session('auth_name'),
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
    public function rekapPembayaran(Request $request): View
    {
        $filter = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'kegiatan_id' => ['nullable', 'integer'],
            'status' => ['nullable', 'string', 'max:30'],
            'metode' => ['nullable', 'string', 'max:50'],
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
        ]);
        $berbayar = Pembayaran::where('Nominal', '>', 0);

        $pembayaranList = (clone $berbayar)->with(['pendaftaran.volunteer', 'pendaftaran.kegiatan'])
            ->when($filter['search'] ?? null, fn ($query, $kata) => $query->where(fn ($grup) => $grup
                ->whereHas('pendaftaran.volunteer', fn ($q) => $q->where('Nama', 'like', '%'.$kata.'%'))
                ->orWhereHas('pendaftaran.kegiatan', fn ($q) => $q->where('Nama_Kegiatan', 'like', '%'.$kata.'%'))))
            ->when($filter['kegiatan_id'] ?? null, fn ($query, $id) => $query->whereHas('pendaftaran', fn ($q) => $q->where('ID_Kegiatan', $id)))
            ->when($filter['status'] ?? null, fn ($query, $status) => $query->whereIn('Status', $status === 'Menunggu' ? ['Menunggu', 'Menunggu Verifikasi'] : [$status]))
            ->when($filter['metode'] ?? null, fn ($query, $metode) => $query->where('Metode_Pembayaran', $metode))
            ->when($filter['tanggal_mulai'] ?? null, fn ($query, $tanggal) => $query->whereDate('Waktu_Bayar', '>=', $tanggal))
            ->when($filter['tanggal_selesai'] ?? null, fn ($query, $tanggal) => $query->whereDate('Waktu_Bayar', '<=', $tanggal))
            ->orderByDesc('ID_Pembayaran')
            ->paginate(10)
            ->withQueryString();

        return view('pengurus.rekap-pembayaran', [
            'pembayaranList' => $pembayaranList,
            'jumlahTransaksi' => (clone $berbayar)->count(),
            'jumlahLunas' => (clone $berbayar)->where('Status', 'Lunas')->count(),
            'totalDiterima' => (clone $berbayar)->where('Status', 'Lunas')->sum('Nominal'),
            'kegiatanList' => Kegiatan::orderBy('Nama_Kegiatan')->get(['ID_Kegiatan', 'Nama_Kegiatan']),
            'metodeList' => (clone $berbayar)->whereNotNull('Metode_Pembayaran')->distinct()->orderBy('Metode_Pembayaran')->pluck('Metode_Pembayaran'),
            'filter' => $filter,
            'nama' => session('auth_name'),
        ]);
    }

    public function detailPembayaran(int $id): View
    {
        return view('pengurus.detail-pembayaran', [
            'pembayaran' => Pembayaran::with(['pendaftaran.volunteer', 'pendaftaran.kegiatan'])->findOrFail($id),
            'nama' => session('auth_name'),
        ]);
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

    public function ubahStatusMandala(int $id, IngatLoginService $ingatLogin): RedirectResponse
    {
        $mandala = Mandala::where('Status_Verifikasi', Mandala::STATUS_APPROVED)->findOrFail($id);

        if ($mandala->ID_Mandala === (int) session('auth_id')) {
            return back()->with('error', 'Kamu tidak dapat menonaktifkan akunmu sendiri.');
        }

        $mandala->update(['Status_Aktif' => ! $mandala->Status_Aktif]);

        if (! $mandala->Status_Aktif) {
            $ingatLogin->cabutSemua('mandala', $mandala->ID_Mandala);
        }

        return back()->with('success', 'Akun '.$mandala->Nama.' sekarang '.($mandala->Status_Aktif ? 'aktif.' : 'nonaktif dan tidak dapat masuk.'));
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
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak sesuai.',
        ]);

        $mandala->Nama = $validated['nama'];
        $mandala->Email = $validated['email'];
        $mandala->No_Telpon = $validated['no_telpon'];
        $mandala->Jabatan = $validated['jabatan'];

        if (! empty($validated['password'])) {
            $mandala->Password = Hash::make($validated['password']);
            app(IngatLoginService::class)->cabutSemua('mandala', $mandala->ID_Mandala);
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
}
