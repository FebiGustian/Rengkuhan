<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CoaController;
use App\Http\Controllers\JurnalUmumController;
use App\Http\Controllers\MidtransWebhookController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\RabController;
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
    Route::get('/kegiatan/{id}', [PengurusController::class, 'detailKegiatan'])->name('kegiatan.show');
    Route::get('/kegiatan/{id}/edit', [PengurusController::class, 'formEditKegiatan'])->name('kegiatan.edit');
    Route::put('/kegiatan/{id}', [PengurusController::class, 'updateKegiatan'])->name('kegiatan.update');
    Route::delete('/kegiatan/{id}', [PengurusController::class, 'destroyKegiatan'])->name('kegiatan.destroy');

    // Kelola Volunteer & Laporan Pendaftar
    Route::get('/volunteer', [PengurusController::class, 'kelolaVolunteer'])->name('volunteer.index');
    Route::get('/volunteer/{id}', [PengurusController::class, 'detailVolunteer'])->name('volunteer.show');
    Route::get('/laporan-pendaftar', [PengurusController::class, 'laporanPendaftar'])->name('laporan.pendaftar');
    Route::get('/pendaftar/{idPendaftaran}', [PengurusController::class, 'detailPendaftar'])->name('detail.pendaftar');

    // Rekap Pembayaran & Verifikasi
    Route::get('/rekap-pembayaran', [PengurusController::class, 'rekapPembayaran'])->name('rekap.pembayaran');
    Route::get('/rekap-pembayaran/{id}', [PengurusController::class, 'detailPembayaran'])->whereNumber('id')->name('rekap.detail');

    // Kelola COA (Chart of Accounts) Baru
    Route::get('/coa', [CoaController::class, 'index'])->name('coa.index');
    Route::post('/coa', [CoaController::class, 'store'])->name('coa.store');
    Route::put('/coa/{id}', [CoaController::class, 'update'])->name('coa.update');
    Route::delete('/coa/{id}', [CoaController::class, 'destroy'])->name('coa.destroy');

    Route::post('/klasifikasi-akun', [CoaController::class, 'storeKlasifikasi'])->name('coa.klasifikasi.store');
    Route::delete('/klasifikasi-akun/{id}', [CoaController::class, 'destroyKlasifikasi'])->name('coa.klasifikasi.destroy');

    // Jurnal Umum
    Route::get('/jurnal-umum', [JurnalUmumController::class, 'index'])->name('jurnal-umum.index');
    Route::put('/jurnal-umum/akun-pembayaran', [JurnalUmumController::class, 'simpanAkunPembayaran'])->name('jurnal-umum.akun-pembayaran');

    // Transaksi pemasukan dan pengeluaran di luar pembayaran volunteer
    Route::get('/transaksi-lain', [TransaksiLainController::class, 'index'])->name('transaksi-lain.index');
    Route::get('/transaksi-lain/tambah/{tipe}', [TransaksiLainController::class, 'create'])->name('transaksi-lain.create');
    Route::post('/transaksi-lain/jenis/{tipe}', [TransaksiLainController::class, 'storeJenis'])->name('transaksi-lain.jenis.store');
    Route::post('/transaksi-lain/tambah/{tipe}', [TransaksiLainController::class, 'store'])->name('transaksi-lain.store');

    Route::get('/transaksi-lain/{id}', [TransaksiLainController::class, 'show'])->whereNumber('id')->name('transaksi-lain.show');
    Route::get('/transaksi-lain/{id}/edit', [TransaksiLainController::class, 'edit'])->whereNumber('id')->name('transaksi-lain.edit');
    Route::put('/transaksi-lain/{id}', [TransaksiLainController::class, 'update'])->whereNumber('id')->name('transaksi-lain.update');
    Route::delete('/transaksi-lain/{id}', [TransaksiLainController::class, 'destroy'])->whereNumber('id')->name('transaksi-lain.destroy');
    Route::patch('/transaksi-lain/{id}/unggah', [TransaksiLainController::class, 'unggah'])->whereNumber('id')->name('transaksi-lain.unggah');
    Route::post('/transaksi-lain/{id}/koreksi', [TransaksiLainController::class, 'koreksi'])->whereNumber('id')->name('transaksi-lain.koreksi');

    // Generate RAB dengan AI
    Route::get('/generate-rab-ai', [RabController::class, 'index'])->name('generate.rab.ai');
    Route::post('/generate-rab-ai', [RabController::class, 'index'])->name('generate.rab.ai.post');
    Route::post('/kegiatan/{idKegiatan}/simpan-rab-ai', [RabController::class, 'simpan'])->name('simpan.rekomendasi.rab');
    Route::get('/rab/{idRab}', [RabController::class, 'show'])->name('rab.detail');
    Route::get('/rab/{idRab}/edit', [RabController::class, 'edit'])->name('rab.edit');
    Route::put('/rab/{idRab}', [RabController::class, 'update'])->name('rab.update');
    Route::get('/rab/{idRab}/excel', [RabController::class, 'excel'])->name('rab.excel');
    Route::get('/rab/{idRab}/pdf', [RabController::class, 'pdf'])->name('rab.pdf');

    // Profil & Edit Akun Mandala
    Route::get('/profil', [PengurusController::class, 'profilMandala'])->name('profil');
    Route::post('/profil/update', [PengurusController::class, 'updateProfilMandala'])->name('profil.update');
    Route::get('/mandala', [PengurusController::class, 'daftarMandala'])->name('mandala.index');
    Route::patch('/mandala/{id}/status', [PengurusController::class, 'ubahStatusMandala'])->name('mandala.status');
    Route::post('/notifikasi/{idNotifikasi}/buka', [NotifikasiController::class, 'buka'])->name('notifikasi.buka');
});

// Alias route bila ada yang mengakses /dashboard/mandala atau /dashboard/admin dialihkan ke pengurus
Route::get('/dashboard/mandala', function () {
    return redirect()->route('pengurus.dashboard');
});
Route::get('/dashboard/admin', function () {
    return redirect()->route('pengurus.dashboard');
});
