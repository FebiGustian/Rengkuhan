<?php

namespace App\Http\Controllers;

use App\Models\Kegiatan;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Volunteer;
use App\Services\MidtransService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Throwable;

class VolunteerController extends Controller
{
    public function dashboard(Request $request)
    {
        $volunteerId = session('auth_id');
        $volunteer = Volunteer::findOrFail($volunteerId);

        $pendaftaranList = Pendaftaran::with(['kegiatan.mandala', 'pembayaran'])
            ->where('ID_Volunteer', $volunteerId)
            ->orderBy('Tanggal_Pendaftaran', 'desc')
            ->get();

        $kegiatanTersedia = Kegiatan::withCount('pendaftaran')
            ->whereDate('Tanggal_Kegiatan', '>=', today())
            ->whereNotIn('ID_Kegiatan', $pendaftaranList->pluck('ID_Kegiatan'))
            ->orderBy('Tanggal_Kegiatan')
            ->limit(3)
            ->get();

        $riwayatKegiatan = Pendaftaran::with('kegiatan')
            ->where('ID_Volunteer', $volunteerId)
            ->whereHas('kegiatan', function ($q) {
                $q->where('Tanggal_Kegiatan', '<', now()->toDateString());
            })
            ->get();

        $totalDiikuti = $pendaftaranList->count();
        $totalSelesai = $riwayatKegiatan->count();
        $menungguPembayaran = Pembayaran::whereHas('pendaftaran', function ($q) use ($volunteerId) {
            $q->where('ID_Volunteer', $volunteerId);
        })->whereIn('Status', ['Menunggu', 'Menunggu Verifikasi'])->count();

        return view('dashboard', [
            'roleLabel' => 'Volunteer',
            'volunteer' => $volunteer,
            'nama' => session('auth_name'),
            'pendaftaranList' => $pendaftaranList,
            'kegiatanTersedia' => $kegiatanTersedia,
            'totalDiikuti' => $totalDiikuti,
            'totalSelesai' => $totalSelesai,
            'menungguPembayaran' => $menungguPembayaran,
        ]);
    }

    public function kegiatan(Request $request)
    {
        $volunteerId = session('auth_id');
        $volunteer = Volunteer::findOrFail($volunteerId);
        $filters = $request->validate([
            'search' => 'nullable|string|max:100',
            'kategori' => 'nullable|string|max:100',
        ]);
        $search = trim($filters['search'] ?? '');
        $selectedCategory = $filters['kategori'] ?? 'all';

        $kegiatanQuery = Kegiatan::withCount('pendaftaran')
            ->whereDoesntHave('pendaftaran', fn ($query) => $query->where('ID_Volunteer', $volunteerId))
            ->whereDate('Tanggal_Kegiatan', '>=', now()->toDateString());

        if ($search !== '') {
            $kegiatanQuery->where('Nama_Kegiatan', 'like', '%'.$search.'%');
        }

        if ($selectedCategory !== 'all' && $selectedCategory !== '') {
            $kegiatanQuery->where('Kategori', $selectedCategory);
        }

        $kegiatanTersedia = $kegiatanQuery
            ->orderBy('Tanggal_Kegiatan')
            ->paginate(9)
            ->withQueryString();

        $kategoriList = Kegiatan::query()
            ->whereDate('Tanggal_Kegiatan', '>=', now()->toDateString())
            ->whereNotNull('Kategori')
            ->where('Kategori', '<>', '')
            ->distinct()
            ->orderBy('Kategori')
            ->pluck('Kategori');

        $pendaftaranList = Pendaftaran::with(['kegiatan', 'pembayaran'])
            ->where('ID_Volunteer', $volunteerId)
            ->whereHas('kegiatan')
            ->orderBy('Tanggal_Pendaftaran', 'desc')
            ->get();

        return view('volunteer.kegiatan', [
            'volunteer' => $volunteer,
            'nama' => session('auth_name'),
            'kegiatanTersedia' => $kegiatanTersedia,
            'kategoriList' => $kategoriList,
            'selectedCategory' => $selectedCategory,
            'search' => $search,
            'pendaftaranList' => $pendaftaranList,
        ]);
    }

    // HALAMAN DETAIL KEGIATAN (FIGMA)
    public function detailKegiatan(int $idKegiatan)
    {
        $volunteerId = session('auth_id');
        $kegiatan = Kegiatan::with(['mandala', 'pendaftaran'])->findOrFail($idKegiatan);

        $registeredKegiatanIds = Pendaftaran::where('ID_Volunteer', $volunteerId)
            ->pluck('ID_Kegiatan')
            ->toArray();

        return view('volunteer.detail-kegiatan', [
            'kegiatan' => $kegiatan,
            'registeredKegiatanIds' => $registeredKegiatanIds,
            'nama' => session('auth_name'),
        ]);
    }

    // FORMULIR PENDAFTARAN (FIGMA)
    public function formDaftarKegiatan(int $idKegiatan)
    {
        $volunteerId = session('auth_id');
        $volunteer = Volunteer::findOrFail($volunteerId);
        $kegiatan = Kegiatan::withCount('pendaftaran')->findOrFail($idKegiatan);

        $already = Pendaftaran::where('ID_Volunteer', $volunteerId)
            ->where('ID_Kegiatan', $idKegiatan)
            ->first();

        if ($already) {
            $pembayaran = Pembayaran::where('ID_Pendaftaran', $already->ID_Pendaftaran)->first();
            if ($pembayaran) {
                return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran);
            }

            return redirect()->route('volunteer.dashboard')->with('info', 'Kamu sudah terdaftar di kegiatan ini.');
        }

        return view('volunteer.formulir-pendaftaran', [
            'kegiatan' => $kegiatan,
            'volunteer' => $volunteer,
            'nama' => session('auth_name'),
        ]);
    }

    // SUBMIT PENDAFTARAN DARI FORMULIR (FIGMA)
    public function submitDaftarKegiatan(Request $request, int $idKegiatan)
    {
        $volunteerId = session('auth_id');
        $kegiatan = Kegiatan::withCount('pendaftaran')->findOrFail($idKegiatan);

        if ($kegiatan->pendaftaran_count >= $kegiatan->Kuota) {
            return back()->with('error', 'Mohon maaf, kuota kegiatan ini sudah penuh.');
        }

        if ($kegiatan->sudahLewat()) {
            return back()->with('error', 'Pendaftaran kegiatan ini sudah ditutup.');
        }

        $validated = $request->validate([
            ...$this->aturanDataDiri('alamat'),
            'motivasi' => 'required|string',
            'pengalaman' => 'nullable|string',
        ]);

        $volunteer = Volunteer::findOrFail($volunteerId);
        $volunteer->update($this->dataDiri($validated, 'alamat'));
        session(['auth_name' => $volunteer->Nama]);

        $nominal = (float) ($kegiatan->Biaya ?? 0);

        $pembayaran = DB::transaction(function () use ($volunteerId, $idKegiatan, $validated, $nominal) {
            // Kunci baris kegiatan agar pendaftaran bersamaan tidak melewati kuota atau tercatat ganda.
            $terkunci = Kegiatan::lockForUpdate()->withCount('pendaftaran')->findOrFail($idKegiatan);
            $sudahDaftar = Pendaftaran::where('ID_Volunteer', $volunteerId)->where('ID_Kegiatan', $idKegiatan)->exists();

            if ($sudahDaftar || $terkunci->pendaftaran_count >= $terkunci->Kuota) {
                return null;
            }

            $pendaftaran = Pendaftaran::create([
                'ID_Volunteer' => $volunteerId,
                'ID_Kegiatan' => $idKegiatan,
                'Tanggal_Pendaftaran' => now()->toDateString(),
                'Alamat' => $validated['alamat'],
                'Motivasi' => $validated['motivasi'],
                'Pengalaman' => $validated['pengalaman'] ?? null,
            ]);

            $isGratis = $nominal <= 0;

            return Pembayaran::create([
                'ID_Pendaftaran' => $pendaftaran->ID_Pendaftaran,
                'Nominal' => $nominal,
                'Metode_Pembayaran' => $isGratis ? 'Gratis' : 'Midtrans Snap',
                'Status' => $isGratis ? 'Lunas' : 'Menunggu',
                'Waktu_Bayar' => $isGratis ? now() : null,
            ]);
        });

        if (! $pembayaran) {
            return redirect()->route('volunteer.kegiatan.detail', $idKegiatan)
                ->with('error', 'Kamu sudah terdaftar di kegiatan ini atau kuotanya sudah penuh.');
        }

        if ($pembayaran->Status === 'Lunas') {
            app(MidtransService::class)->sendInvoiceEmail($pembayaran);

            return redirect()->route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran)
                ->with('success', 'Pendaftaran kegiatan gratis berhasil dikonfirmasi!');
        }

        return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
            ->with('success', 'Pendaftaran berhasil dikirim! Silakan lanjutkan pembayaran via Midtrans.');
    }

    // HALAMAN PILIH METODE PEMBAYARAN (DIARAHKAN KE MIDTRANS SNAP CHECKOUT)
    public function pilihMetodePembayaran(int $idPembayaran): RedirectResponse
    {
        return redirect()->route('volunteer.pembayaran.instruksi', $idPembayaran);
    }

    // PROSES PILIHAN METODE KE INSTRUKSI MIDTRANS SNAP
    public function prosesPilihanMetode(Request $request, int $idPembayaran): RedirectResponse
    {
        return redirect()->route('volunteer.pembayaran.instruksi', $idPembayaran);
    }

    // HALAMAN PEMBAYARAN MIDTRANS SNAP (OPSI A)
    public function instruksiPembayaran(int $idPembayaran, MidtransService $midtransService)
    {
        $pembayaran = $this->findOwnedPembayaran($idPembayaran);

        if ($pembayaran->Status === 'Lunas') {
            app(MidtransService::class)->sendInvoiceEmail($pembayaran);

            return redirect()->route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran);
        }

        if ((float) $pembayaran->Nominal <= 0) {
            $pembayaran->update([
                'Status' => 'Lunas',
                'Metode_Pembayaran' => 'Gratis',
                'Waktu_Bayar' => now(),
            ]);

            return redirect()->route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran);
        }

        $snapToken = $pembayaran->Snap_Token;
        $orderId = $pembayaran->Order_ID;
        $midtransError = null;

        if (! in_array($pembayaran->Status, ['Gagal', 'Kadaluarsa'], true)) {
            try {
                $snapData = $midtransService->createSnapTransaction($pembayaran);
                $snapToken = $snapData['snap_token'];
                $orderId = $snapData['order_id'];
            } catch (Throwable $exception) {
                $midtransError = $exception->getMessage();
            }
        }

        return view('volunteer.instruksi-pembayaran', [
            'pembayaran' => $pembayaran->refresh(),
            'pendaftaran' => $pembayaran->pendaftaran,
            'nama' => session('auth_name'),
            'snapToken' => $snapToken,
            'orderId' => $orderId,
            'snapJsUrl' => $midtransService->snapJsUrl(),
            'clientKey' => $midtransService->clientKey(),
            'isProduction' => $midtransService->isProduction(),
            'midtransError' => $midtransError,
        ]);
    }

    // SINKRONISASI STATUS DARI CALLBACK POPUP MIDTRANS SNAP (AJAX)
    public function syncStatusMidtrans(int $idPembayaran, MidtransService $midtransService): JsonResponse
    {
        $pembayaran = $this->findOwnedPembayaran($idPembayaran);

        if ($pembayaran->Status === 'Lunas') {
            return response()->json([
                'status' => 'Lunas',
                'metode' => $pembayaran->Metode_Pembayaran,
                'redirect_url' => route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran),
            ]);
        }

        if (empty($pembayaran->Order_ID)) {
            return response()->json([
                'status' => $pembayaran->Status,
                'message' => 'Order ID Midtrans belum dibuat.',
            ], 422);
        }

        try {
            $payload = $midtransService->getTransactionStatus($pembayaran->Order_ID);
            $pembayaran = $midtransService->syncFromMidtransPayload($pembayaran, $payload);

            return response()->json([
                'status' => $pembayaran->Status,
                'transaction_status' => $payload['transaction_status'] ?? null,
                'metode' => $pembayaran->Metode_Pembayaran,
                'redirect_url' => $pembayaran->Status === 'Lunas'
                    ? route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran)
                    : route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran),
            ]);
        } catch (Throwable $exception) {
            return response()->json([
                'status' => $pembayaran->Status,
                'message' => $exception->getMessage(),
            ], 502);
        }
    }

    // CEK STATUS PEMBAYARAN KE MIDTRANS API & REDIRECT FINISH SNAP
    public function cekStatusPembayaran(int $idPembayaran, MidtransService $midtransService): RedirectResponse
    {
        $pembayaran = $this->findOwnedPembayaran($idPembayaran);

        if ($pembayaran->Status === 'Lunas') {
            app(MidtransService::class)->sendInvoiceEmail($pembayaran);

            return redirect()->route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran)
                ->with('success', 'Pembayaran kamu sudah terkonfirmasi lunas!');
        }

        if (empty($pembayaran->Order_ID)) {
            return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                ->with('info', 'Klik tombol Pilih metode pembayaran untuk membuka jendela pembayaran Midtrans.');
        }

        try {
            $payload = $midtransService->getTransactionStatus($pembayaran->Order_ID);
            $pembayaran = $midtransService->syncFromMidtransPayload($pembayaran, $payload);

            if ($pembayaran->Status === 'Lunas') {
                return redirect()->route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran)
                    ->with('success', 'Pembayaran via Midtrans berhasil diverifikasi!');
            }

            if (($payload['transaction_status'] ?? '') === 'not_selected') {
                return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                    ->with('info', 'Kamu belum memilih metode pembayaran di Midtrans Snap. Silakan klik "Pilih metode pembayaran".');
            }

            if (in_array($pembayaran->Status, ['Gagal', 'Kadaluarsa'], true)) {
                return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                    ->with('error', 'Transaksi sebelumnya berstatus '.$pembayaran->Status.'. Klik "Ganti metode pembayaran" untuk membayar ulang.');
            }

            return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                ->with('info', 'Status transaksi di Midtrans masih Menunggu pembayaran. Jika sudah menyelesaikan di Simulator/m-Banking, klik Cek Status lagi.');
        } catch (Throwable $exception) {
            return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                ->with('error', $exception->getMessage());
        }
    }

    // BUAT ULANG SNAP TOKEN JIKA KADALUARSA / GAGAL / INGIN RESET METODE
    public function regenerasiSnap(int $idPembayaran, MidtransService $midtransService): RedirectResponse
    {
        $pembayaran = $this->findOwnedPembayaran($idPembayaran);

        if ($pembayaran->Status === 'Lunas') {
            app(MidtransService::class)->sendInvoiceEmail($pembayaran);

            return redirect()->route('volunteer.pembayaran.sukses', $pembayaran->ID_Pembayaran);
        }

        try {
            $midtransService->createSnapTransaction($pembayaran, true);

            return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                ->with('success', 'Tagihan siap dibayar dengan metode lain. Silakan klik Pilih metode pembayaran.');
        } catch (Throwable $exception) {
            return redirect()->route('volunteer.pembayaran.instruksi', $pembayaran->ID_Pembayaran)
                ->with('error', $exception->getMessage());
        }
    }

    protected function findOwnedPembayaran(int $idPembayaran): Pembayaran
    {
        $volunteerId = session('auth_id');

        return Pembayaran::with(['pendaftaran.kegiatan', 'pendaftaran.volunteer'])
            ->whereHas('pendaftaran', function ($q) use ($volunteerId) {
                $q->where('ID_Volunteer', $volunteerId);
            })
            ->findOrFail($idPembayaran);
    }

    // HALAMAN STRUK PEMBAYARAN BERHASIL (FIGMA)
    public function pembayaranBerhasil(int $idPembayaran, MidtransService $midtransService)
    {
        $volunteerId = session('auth_id');
        $pembayaran = Pembayaran::with(['pendaftaran.kegiatan', 'pendaftaran.volunteer'])
            ->whereHas('pendaftaran', function ($q) use ($volunteerId) {
                $q->where('ID_Volunteer', $volunteerId);
            })
            ->findOrFail($idPembayaran);

        $midtransService->ensureMandalaPaymentNotification($pembayaran);

        return view('volunteer.pembayaran-berhasil', [
            'pembayaran' => $pembayaran,
            'pendaftaran' => $pembayaran->pendaftaran,
            'nama' => session('auth_name'),
        ]);
    }

    // HALAMAN PEMBAYARAN: DAFTAR TAGIHAN YANG BELUM LUNAS
    public function halamanPembayaran(): View
    {
        $pembayaranList = Pembayaran::with('pendaftaran.kegiatan')
            ->whereHas('pendaftaran', fn ($query) => $query->where('ID_Volunteer', session('auth_id')))
            ->orderByDesc('ID_Pembayaran')
            ->get();

        return view('volunteer.pembayaran', [
            'tagihanList' => $pembayaranList->filter->perluDibayar()->values(),
            'jumlahLunas' => $pembayaranList->where('Status', 'Lunas')->count(),
            'nama' => session('auth_name'),
        ]);
    }

    // ROUTE MENU "RIWAYAT PENDAFTARAN" (HALAMAN KHUSUS DENGAN FILTER KEGIATAN & STATUS PEMBAYARAN)
    public function riwayatPendaftaran(Request $request)
    {
        $volunteerId = session('auth_id');
        $volunteer = Volunteer::findOrFail($volunteerId);

        $query = Pendaftaran::with(['kegiatan.mandala', 'pembayaran'])
            ->where('ID_Volunteer', $volunteerId);

        if ($request->filled('kegiatan_id') && $request->kegiatan_id !== 'all') {
            $query->where('ID_Kegiatan', $request->kegiatan_id);
        }

        if ($request->filled('status_pembayaran') && $request->status_pembayaran !== 'all') {
            $status = $request->status_pembayaran;
            $query->whereHas('pembayaran', function ($p) use ($status) {
                if ($status === 'Lunas') {
                    $p->where('Status', 'Lunas');
                } else {
                    $p->where('Status', '!=', 'Lunas');
                }
            });
        }

        $pendaftaranList = $query->orderBy('Tanggal_Pendaftaran', 'desc')->get();

        // Daftar kegiatan yang pernah didaftar oleh volunteer ini untuk opsi filter
        $registeredKegiatan = Pendaftaran::with('kegiatan')
            ->where('ID_Volunteer', $volunteerId)
            ->get()
            ->pluck('kegiatan')
            ->unique('ID_Kegiatan')
            ->filter();

        return view('volunteer.riwayat-pendaftaran', [
            'volunteer' => $volunteer,
            'nama' => session('auth_name'),
            'pendaftaranList' => $pendaftaranList,
            'registeredKegiatan' => $registeredKegiatan,
            'selectedKegiatan' => $request->kegiatan_id,
            'selectedStatus' => $request->status_pembayaran,
        ]);
    }

    // ROUTE MENU "RIWAYAT PEMBAYARAN" (HANYA STATUS LUNAS / BERHASIL)
    public function riwayatPembayaran()
    {
        $volunteerId = session('auth_id');
        $volunteer = Volunteer::findOrFail($volunteerId);

        $pembayaranList = Pembayaran::with(['pendaftaran.kegiatan'])
            ->whereHas('pendaftaran', function ($q) use ($volunteerId) {
                $q->where('ID_Volunteer', $volunteerId);
            })
            ->where('Status', 'Lunas')
            ->orderBy('ID_Pembayaran', 'desc')
            ->get();

        return view('volunteer.riwayat-pembayaran', [
            'volunteer' => $volunteer,
            'nama' => session('auth_name'),
            'pembayaranList' => $pembayaranList,
        ]);
    }

    // ROUTE MENU "RIWAYAT" DI SIDEBAR (REDIRECT KE RIWAYAT PENDAFTARAN)
    public function halamanRiwayat()
    {
        return redirect()->route('volunteer.riwayat.pendaftaran');
    }

    public function profil(): View
    {
        $volunteer = Volunteer::findOrFail(session('auth_id'));

        return view('volunteer.profil', [
            'volunteer' => $volunteer,
            'nama' => session('auth_name'),
        ]);
    }

    public function updateProfil(Request $request): RedirectResponse
    {
        $volunteerId = session('auth_id');
        $volunteer = Volunteer::findOrFail($volunteerId);

        $validated = $request->validate([
            ...$this->aturanDataDiri('alamat_domisili'),
            'foto_profil' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
        ]);

        $fotoLama = $volunteer->Foto_Profil;
        $volunteer->fill($this->dataDiri($validated, 'alamat_domisili'));

        if ($request->hasFile('foto_profil')) {
            $volunteer->Foto_Profil = $request->file('foto_profil')->store('profil/volunteer', 'public');
        }

        $volunteer->save();

        if ($request->hasFile('foto_profil') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        session(['auth_name' => $volunteer->Nama]);

        return back()->with('success', 'Profil kamu berhasil diperbarui!');
    }

    /** @return array<string, string> */
    private function aturanDataDiri(string $kolomAlamat): array
    {
        return [
            'nama' => 'required|string|max:100',
            'nama_panggilan' => 'required|string|max:50',
            'umur' => 'required|integer|min:10|max:100',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'no_telpon' => 'required|string|max:20',
            $kolomAlamat => 'required|string|max:255',
            'instagram' => ['nullable', 'string', 'max:31', 'regex:/^@?[A-Za-z0-9._]+$/'],
        ];
    }

    /** @return array<string, mixed> */
    private function dataDiri(array $data, string $kolomAlamat): array
    {
        return [
            'Nama' => $data['nama'],
            'Nama_Panggilan' => $data['nama_panggilan'],
            'Umur' => $data['umur'],
            'Jenis_Kelamin' => $data['jenis_kelamin'],
            'No_Telpon' => $data['no_telpon'],
            'Alamat_Domisili' => $data[$kolomAlamat],
            'Instagram' => ltrim($data['instagram'] ?? '', '@') ?: null,
        ];
    }
}
