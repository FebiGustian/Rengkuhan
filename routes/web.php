<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\TransaksiLainController;
use App\Http\Controllers\VolunteerController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Ranah Rengkuh (Rengkuhan)
|--------------------------------------------------------------------------
*/

// Halaman Beranda & Pilihan Role
Route::get('/', [AuthController::class, 'showRoleSelection'])->name('home');
Route::post('/pilih-role', [AuthController::class, 'selectRole'])->name('pilih-role');

// Autentikasi (Login & Register)
Route::get('/login/{role}', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/{role}', [AuthController::class, 'login']);
Route::get('/register/volunteer', [AuthController::class, 'showRegisterVolunteer'])->name('register.volunteer');
Route::post('/register/volunteer', [AuthController::class, 'registerVolunteer']);
Route::get('/register/mandala', [AuthController::class, 'showRegisterMandala'])->name('register.mandala');
Route::post('/register/mandala', [AuthController::class, 'registerMandala']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Midtrans Webhook (Notification URL)
Route::post('/midtrans/notification', MidtransWebhookController::class)->name('midtrans.notification');

// Area Volunteer (Dilindungi Middleware)
Route::middleware(['role:volunteer'])->prefix('dashboard/volunteer')->name('volunteer.')->group(function () {
    Route::get('/', [VolunteerController::class, 'dashboard'])->name('dashboard');
    Route::get('/kegiatan', [VolunteerController::class, 'kegiatan'])->name('kegiatan');
    Route::get('/kegiatan/{idKegiatan}', [VolunteerController::class, 'detailKegiatan'])->name('kegiatan.detail');
    Route::get('/kegiatan/{idKegiatan}/daftar', [VolunteerController::class, 'formDaftarKegiatan'])->name('kegiatan.daftar.form');
    Route::post('/kegiatan/{idKegiatan}/daftar', [VolunteerController::class, 'submitDaftarKegiatan'])->name('kegiatan.daftar.submit');

    // Pembayaran (Midtrans Snap) & Riwayat
    Route::get('/pembayaran', [VolunteerController::class, 'halamanPembayaran'])->name('pembayaran');
    Route::get('/pembayaran/{idPembayaran}/metode', [VolunteerController::class, 'pilihMetodePembayaran'])->name('pembayaran.metode');
    Route::post('/pembayaran/{idPembayaran}/metode', [VolunteerController::class, 'prosesPilihanMetode'])->name('pembayaran.proses');
    Route::get('/pembayaran/{idPembayaran}/instruksi', [VolunteerController::class, 'instruksiPembayaran'])->name('pembayaran.instruksi');
    Route::post('/pembayaran/{idPembayaran}/sync-status', [VolunteerController::class, 'syncStatusMidtrans'])->name('pembayaran.sync-status');
    Route::match(['get', 'post'], '/pembayaran/{idPembayaran}/cek-status', [VolunteerController::class, 'cekStatusPembayaran'])->name('pembayaran.cek-status');
    Route::post('/pembayaran/{idPembayaran}/regenerasi-snap', [VolunteerController::class, 'regenerasiSnap'])->name('pembayaran.regenerasi-snap');
    Route::get('/pembayaran/{idPembayaran}/sukses', [VolunteerController::class, 'pembayaranBerhasil'])->name('pembayaran.sukses');
    Route::post('/pembayaran/{idPembayaran}/konfirmasi', [VolunteerController::class, 'konfirmasiPembayaran'])->name('pembayaran.konfirmasi');

    // Halaman Riwayat Baru Terpisah (Figma)
    Route::get('/riwayat-pendaftaran', [VolunteerController::class, 'riwayatPendaftaran'])->name('riwayat.pendaftaran');
    Route::get('/riwayat-pembayaran', [VolunteerController::class, 'riwayatPembayaran'])->name('riwayat.pembayaran');
    Route::get('/riwayat', [VolunteerController::class, 'halamanRiwayat'])->name('riwayat');
    Route::post('/notifikasi/{idNotifikasi}/buka', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');

    // Profil
    Route::get('/profil', [VolunteerController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [VolunteerController::class, 'updateProfil'])->name('profil.update');
});

// Area Pengurus (Mandala)
Route::middleware(['role:pengurus'])->prefix('dashboard/pengurus')->name('pengurus.')->group(function () {
    Route::get('/', [PengurusController::class, 'dashboard'])->name('dashboard');
    Route::post('/verifikasi-mandala/{id}/setujui', [PengurusController::class, 'approveMandalaRegistration'])->name('mandala-registration.approve');
    Route::post('/verifikasi-mandala/{id}/tolak', [PengurusController::class, 'rejectMandalaRegistration'])->name('mandala-registration.reject');

    // Kelola Kegiatan
    Route::get('/kegiatan', [PengurusController::class, 'kelolaKegiatan'])->name('kegiatan.index');
    Route::get('/kegiatan/tambah', [PengurusController::class, 'formTambahKegiatan'])->name('kegiatan.tambah');
    Route::post('/kegiatan', [PengurusController::class, 'storeKegiatan'])->name('kegiatan.store');
    Route::get('/kegiatan/{id}/edit', [PengurusController::class, 'formEditKegiatan'])->name('kegiatan.edit');
    Route::put('/kegiatan/{id}', [PengurusController::class, 'updateKegiatan'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [PengurusController::class, 'destroyKegiatan'])->name('kegiatan.destroy');

    // Kelola Volunteer & Laporan Pendaftar
    Route::get('/volunteer', [PengurusController::class, 'kelolaVolunteer'])->name('volunteer.index');
    Route::get('/laporan-pendaftar', [PengurusController::class, 'laporanPendaftar'])->name('laporan.pendaftar');
    Route::get('/laporan-pendaftar/pdf', [PengurusController::class, 'laporanPendaftarPdf'])->name('laporan.pendaftar.pdf');
    Route::get('/pendaftar/{idPendaftaran}', [PengurusController::class, 'detailPendaftar'])->name('detail.pendaftar');

    // Rekap Pembayaran & Verifikasi
    Route::get('/rekap-pembayaran', [PengurusController::class, 'rekapPembayaran'])->name('rekap.pembayaran');

    // Kelola COA (Chart of Accounts) Baru
    Route::get('/coa', [PengurusController::class, 'indexCoa'])->name('coa.index');
    Route::post('/coa', [PengurusController::class, 'storeCoa'])->name('coa.store');
    Route::put('/coa/{id}', [PengurusController::class, 'updateCoa'])->name('coa.update');
    Route::delete('/coa/{id}', [PengurusController::class, 'destroyCoa'])->name('coa.destroy');

    // Transaksi pemasukan dan pengeluaran di luar pembayaran volunteer
    Route::get('/transaksi-lain', [TransaksiLainController::class, 'index'])->name('transaksi-lain.index');
    Route::get('/transaksi-lain/tambah/{tipe}', [TransaksiLainController::class, 'create'])->name('transaksi-lain.create');
    Route::post('/transaksi-lain/jenis/{tipe}', [TransaksiLainController::class, 'storeJenis'])->name('transaksi-lain.jenis.store');
    Route::post('/transaksi-lain/tambah/{tipe}', [TransaksiLainController::class, 'store'])->name('transaksi-lain.store');

    // Generate RAB dengan AI
    Route::get('/generate-rab-ai', [PengurusController::class, 'generateRabAi'])->name('generate.rab.ai');
    Route::post('/generate-rab-ai', [PengurusController::class, 'generateRabAi'])->name('generate.rab.ai.post');
    Route::post('/kegiatan/{idKegiatan}/simpan-rab-ai', [PengurusController::class, 'simpanRekomendasiRab'])->name('simpan.rekomendasi.rab');
    Route::get('/rab/{idRab}', [PengurusController::class, 'detailRab'])->name('rab.detail');

    // Profil & Edit Akun Mandala
    Route::get('/profil', [PengurusController::class, 'profilMandala'])->name('profil');
    Route::post('/profil/update', [PengurusController::class, 'updateProfilMandala'])->name('profil.update');
    Route::get('/mandala', [PengurusController::class, 'daftarMandala'])->name('mandala.index');
    Route::post('/notifikasi/{idNotifikasi}/buka', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
});

// Alias route bila ada yang mengakses /dashboard/mandala atau /dashboard/admin dialihkan ke pengurus
Route::get('/dashboard/mandala', function () {
    return redirect()->route('pengurus.dashboard');
});
Route::get('/dashboard/admin', function () {
    return redirect()->route('pengurus.dashboard');
});
