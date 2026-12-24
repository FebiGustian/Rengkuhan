<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    private const KLASIFIKASI = [
        ['11', 'Aset Lancar', 'Aset'],
        ['12', 'Aset Tetap', 'Aset'],
        ['21', 'Utang Lancar', 'Utang'],
        ['22', 'Utang Jangka Panjang', 'Utang'],
        ['31', 'Modal', 'Modal'],
        ['41', 'Pendapatan Kegiatan', 'Pendapatan'],
        ['42', 'Pendapatan Lain-Lain', 'Pendapatan'],
        ['51', 'Beban Kegiatan', 'Beban'],
        ['52', 'Beban Lain-Lain', 'Beban'],
    ];

    public function up(): void
    {
        Schema::create('klasifikasi_akun', function (Blueprint $table): void {
            $table->increments('ID_Klasifikasi');
            $table->string('Nomor', 2)->unique();
            $table->string('Nama', 100);
            $table->string('Jenis', 20);
        });

        foreach (self::KLASIFIKASI as [$nomor, $nama, $jenis]) {
            DB::table('klasifikasi_akun')->insert(['Nomor' => $nomor, 'Nama' => $nama, 'Jenis' => $jenis]);
        }

        Schema::table('coa', function (Blueprint $table): void {
            $table->string('No_Akun', 10)->nullable()->unique();
            $table->unsignedInteger('ID_Klasifikasi')->nullable();
            // Menandai akun yang dipakai jurnal otomatis pembayaran volunteer.
            $table->string('Peran', 30)->nullable()->unique();
            $table->string('Posisi', 20)->nullable()->change();
            $table->foreign('ID_Klasifikasi')->references('ID_Klasifikasi')->on('klasifikasi_akun')->restrictOnDelete();
        });

        $this->nomoriAkunLama();

        Schema::table('transaksi_lain', function (Blueprint $table): void {
            $table->string('Status', 20)->default('draf')->index();
            $table->unsignedInteger('ID_Akun_Debit')->nullable();
            $table->unsignedInteger('ID_Akun_Kredit')->nullable();
            $table->unsignedInteger('ID_Akun')->nullable()->change();
            $table->string('Posisi', 20)->nullable()->change();
            $table->string('Bukti_Nota', 255)->nullable()->change();
            $table->foreign('ID_Akun_Debit')->references('ID_Akun')->on('coa')->restrictOnDelete();
            $table->foreign('ID_Akun_Kredit')->references('ID_Akun')->on('coa')->restrictOnDelete();
        });

        // Data lama hanya punya satu sisi akun, sehingga tetap draf sampai pasangannya dipilih.
        DB::table('transaksi_lain')->where('Posisi', 'Debit')->update(['ID_Akun_Debit' => DB::raw('ID_Akun')]);
        DB::table('transaksi_lain')->where('Posisi', 'Kredit')->update(['ID_Akun_Kredit' => DB::raw('ID_Akun')]);
    }

    public function down(): void
    {
        Schema::table('transaksi_lain', function (Blueprint $table): void {
            $table->dropForeign(['ID_Akun_Debit']);
            $table->dropForeign(['ID_Akun_Kredit']);
            $table->dropIndex(['Status']);
            $table->dropColumn(['Status', 'ID_Akun_Debit', 'ID_Akun_Kredit']);
        });

        Schema::table('coa', function (Blueprint $table): void {
            $table->dropForeign(['ID_Klasifikasi']);
            $table->dropUnique(['No_Akun']);
            $table->dropUnique(['Peran']);
            $table->dropColumn(['No_Akun', 'ID_Klasifikasi', 'Peran']);
        });

        Schema::dropIfExists('klasifikasi_akun');
    }

    private function nomoriAkunLama(): void
    {
        $klasifikasi = DB::table('klasifikasi_akun')->get()->keyBy('Nomor');
        $urutan = [];

        foreach (DB::table('coa')->orderBy('ID_Akun')->get() as $akun) {
            $jenis = mb_strtolower($akun->Jenis_Akun);
            $nomor = match (true) {
                str_contains($jenis, 'tetap') => '12',
                str_contains($jenis, 'aset'), str_contains($jenis, 'aktiva') => '11',
                str_contains($jenis, 'utang'), str_contains($jenis, 'kewajiban') => '21',
                str_contains($jenis, 'modal'), str_contains($jenis, 'ekuitas') => '31',
                str_contains($jenis, 'pendapatan') => '41',
                default => '51',
            };
            $urutan[$nomor] = ($urutan[$nomor] ?? 0) + 1;

            DB::table('coa')->where('ID_Akun', $akun->ID_Akun)->update([
                'No_Akun' => $nomor.$urutan[$nomor],
                'ID_Klasifikasi' => $klasifikasi[$nomor]->ID_Klasifikasi,
                'Jenis_Akun' => $klasifikasi[$nomor]->Jenis,
            ]);
        }

        $kas = DB::table('coa')->where('Jenis_Akun', 'Aset')->where('Nama_Akun', 'like', '%bank%')->orderBy('ID_Akun')->first()
            ?? DB::table('coa')->where('Jenis_Akun', 'Aset')->where('Nama_Akun', 'like', '%kas%')->orderBy('ID_Akun')->first();
        $pendapatan = DB::table('coa')->where('Jenis_Akun', 'Pendapatan')->where('Nama_Akun', 'like', '%volunteer%')->orderBy('ID_Akun')->first();

        if ($kas) {
            DB::table('coa')->where('ID_Akun', $kas->ID_Akun)->update(['Peran' => 'kas_pembayaran']);
        }
        if ($pendapatan) {
            DB::table('coa')->where('ID_Akun', $pendapatan->ID_Akun)->update(['Peran' => 'pendapatan_pembayaran']);
        }
    }
};
