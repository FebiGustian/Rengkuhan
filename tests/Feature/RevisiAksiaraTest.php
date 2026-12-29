<?php

namespace Tests\Feature;

use App\Models\Coa;
use App\Models\Kegiatan;
use App\Models\KlasifikasiAkun;
use App\Models\Mandala;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Rab;
use App\Models\TransaksiLain;
use App\Models\Volunteer;
use App\Services\IngatLoginService;
use App\Services\JurnalUmumService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RevisiAksiaraTest extends TestCase
{
    use RefreshDatabase;

    private Mandala $mandala;

    private Volunteer $volunteer;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Http::preventStrayRequests();
        config(['services.gemini.api_key' => null]);
        $this->seed(DatabaseSeeder::class);
        $this->mandala = Mandala::firstOrFail();
        $this->volunteer = Volunteer::firstOrFail();
    }

    private function sebagaiMandala(): static
    {
        return $this->withSession(['auth_id' => $this->mandala->ID_Mandala, 'auth_role' => 'mandala', 'auth_name' => 'Uji']);
    }

    private function sebagaiVolunteer(?Volunteer $volunteer = null): static
    {
        return $this->withSession(['auth_id' => ($volunteer ?? $this->volunteer)->ID_Volunteer, 'auth_role' => 'volunteer', 'auth_name' => 'Uji']);
    }

    public function test_semua_halaman_mandala_terbuka(): void
    {
        $id = Kegiatan::first()->ID_Kegiatan;
        foreach ([
            route('pengurus.dashboard'), route('pengurus.kegiatan.index'), route('pengurus.kegiatan.show', $id), route('pengurus.kegiatan.edit', $id),
            route('pengurus.kegiatan.tambah'), route('pengurus.volunteer.index'), route('pengurus.volunteer.show', $this->volunteer->ID_Volunteer),
            route('pengurus.mandala.index'), route('pengurus.laporan.pendaftar'), route('pengurus.laporan.pendaftar', ['print' => 1]), route('pengurus.rekap.pembayaran'),
            route('pengurus.generate.rab.ai'), route('pengurus.rab.detail', 1), route('pengurus.rab.edit', 1), route('pengurus.rekap.detail', 1), route('pengurus.rekap.pembayaran', ['status' => 'Menunggu', 'tanggal_mulai' => '2026-01-01', 'kegiatan_id' => 1, 'search' => 'a']), route('pengurus.detail.pendaftar', 1), route('pengurus.rab.pdf', 1), route('pengurus.coa.index'), route('pengurus.coa.index', ['edit' => 1]),
            route('pengurus.transaksi-lain.index'), route('pengurus.transaksi-lain.create', 'pemasukan'), route('pengurus.transaksi-lain.create', 'pengeluaran'), route('pengurus.jurnal-umum.index'), route('pengurus.profil'),
        ] as $url) {
            $this->assertSame(200, $this->sebagaiMandala()->get($url)->status(), $url);
        }
    }

    public function test_semua_halaman_volunteer_terbuka(): void
    {
        foreach (['dashboard', 'kegiatan', 'pembayaran', 'profil', 'riwayat.pendaftaran', 'riwayat.pembayaran'] as $nama) {
            $this->assertSame(200, $this->sebagaiVolunteer()->get(route('volunteer.'.$nama))->status(), $nama);
        }
    }

    public function test_volunteer_tanpa_tagihan_tetap_di_halaman_pembayaran(): void
    {
        $baru = Volunteer::create(['Nama' => 'Raihan', 'Email' => 'raihan@example.com', 'Password' => 'x']);

        $this->sebagaiVolunteer($baru)->get(route('volunteer.pembayaran'))->assertOk()->assertSee('Tidak ada tagihan');
    }

    public function test_isi_formulir_volunteer_tampil_di_mandala_dan_tidak_tercatat_ganda(): void
    {
        $baru = Volunteer::create(['Nama' => 'Raihan', 'Email' => 'raihan@example.com', 'Password' => 'x']);
        $kegiatan = Kegiatan::first();
        $isi = ['nama' => 'Raihan Putra', 'nama_panggilan' => 'Rai', 'umur' => 22, 'jenis_kelamin' => 'Laki-laki', 'no_telpon' => '0812', 'alamat' => 'Tembalang', 'instagram' => '@rai.putra', 'motivasi' => 'Ingin mengajar', 'pengalaman' => 'Panitia'];

        $this->sebagaiVolunteer($baru)->post(route('volunteer.kegiatan.daftar.submit', $kegiatan->ID_Kegiatan), $isi)->assertSessionHasNoErrors();
        $this->sebagaiVolunteer($baru)->post(route('volunteer.kegiatan.daftar.submit', $kegiatan->ID_Kegiatan), $isi);
        $this->assertSame(1, Pendaftaran::where('ID_Volunteer', $baru->ID_Volunteer)->count());

        $this->sebagaiMandala()->get(route('pengurus.detail.pendaftar', Pendaftaran::where('ID_Volunteer', $baru->ID_Volunteer)->value('ID_Pendaftaran')))
            ->assertOk()->assertSee(['Raihan Putra', 'Rai', '22 tahun', 'Laki-laki', 'Tembalang', '@rai.putra', 'Ingin mengajar', 'Panitia']);
        $this->sebagaiVolunteer($baru)->get(route('volunteer.kegiatan'))->assertDontSee(route('volunteer.kegiatan.daftar.form', $kegiatan->ID_Kegiatan));
    }

    public function test_filter_kegiatan_memakai_program_dari_database(): void
    {
        Kegiatan::first()->update(['Kategori' => 'Kesehatan', 'Tanggal_Kegiatan' => '2027-03-10']);

        $this->sebagaiMandala()->get(route('pengurus.kegiatan.index', ['kategori' => 'Kesehatan', 'tanggal_mulai' => '2027-03-01', 'tanggal_selesai' => '2027-03-31']))
            ->assertSee('10/03/2027')->assertSee('1 kegiatan')->assertSee('<option value="Kesehatan" selected>', false);
    }

    public function test_login_ingat_saya_bertahan_tanpa_sesi(): void
    {
        $respons = $this->post('/login/volunteer', ['email' => 'volunteer@rengkuhan.org', 'password' => 'volunteer12345', 'ingat' => 1])->assertRedirect(route('volunteer.dashboard'));
        $cookie = $respons->getCookie(IngatLoginService::COOKIE);
        $this->assertEqualsWithDelta(now()->addDays(14)->timestamp, $cookie->getExpiresTime(), 60);
        $this->flushSession();

        $this->withCookie(IngatLoginService::COOKIE, $cookie->getValue())->get(route('volunteer.dashboard'))->assertOk();
        $this->flushSession();
        $this->withCookie(IngatLoginService::COOKIE, $cookie->getValue())->get('/login/volunteer')->assertRedirect(route('volunteer.dashboard'));
        $this->withCookie(IngatLoginService::COOKIE, $cookie->getValue())->post('/logout');
        $this->flushSession();
        $this->withCookie(IngatLoginService::COOKIE, $cookie->getValue())->get(route('volunteer.dashboard'))->assertRedirect('/login/volunteer');
    }

    public function test_mandala_nonaktif_tidak_bisa_masuk(): void
    {
        $lain = Mandala::where('ID_Mandala', '!=', $this->mandala->ID_Mandala)->first();
        $this->sebagaiMandala()->patch(route('pengurus.mandala.status', $lain->ID_Mandala))->assertSessionHas('success');
        $this->sebagaiMandala()->patch(route('pengurus.mandala.status', $this->mandala->ID_Mandala))->assertSessionHas('error');
        $this->flushSession();
        $this->withSession(['auth_id' => $lain->ID_Mandala, 'auth_role' => 'mandala'])->get(route('pengurus.dashboard'))->assertRedirect('/login/mandala');
        $this->post('/login/mandala', ['email' => 'pengurus@rengkuhan.org', 'password' => 'pengurus12345'])->assertSessionHasErrors('login');
    }

    public function test_nomor_akun_otomatis_menurut_klasifikasi(): void
    {
        $utang = KlasifikasiAkun::where('Nomor', '21')->first();
        $this->sebagaiMandala()->post(route('pengurus.coa.store'), ['id_klasifikasi' => $utang->ID_Klasifikasi, 'nama_akun' => 'Utang Usaha'])->assertSessionHasNoErrors();
        $this->sebagaiMandala()->post(route('pengurus.coa.store'), ['id_klasifikasi' => $utang->ID_Klasifikasi, 'nama_akun' => 'Salah', 'no_akun' => '111'])->assertSessionHasErrors('no_akun');
        $this->assertSame('211', Coa::where('Nama_Akun', 'Utang Usaha')->value('No_Akun'));
        $this->sebagaiMandala()->post(route('pengurus.coa.klasifikasi.store'), ['jenis' => 'Aset', 'nama' => 'Investasi', 'nomor' => '53'])->assertSessionHasErrors('nomor', null, 'klasifikasi');
    }

    public function test_rab_mengikuti_catatan_tersimpan_dan_bisa_diekspor(): void
    {
        $id = Kegiatan::first()->ID_Kegiatan;
        $catatan = "Bibit mangrove: 100 batang @ 8.000\nSewa tenda 2 unit Rp 350rb";
        $this->sebagaiMandala()->post(route('pengurus.generate.rab.ai.post'), ['kegiatan_id' => $id, 'catatan_biaya' => $catatan])
            ->assertOk()->assertSee('Bibit mangrove')->assertViewHas('catatan', $catatan)
            ->assertViewHas('hasil', fn ($h) => $h['items'][0]['qty'] === 100 && $h['items'][0]['harga'] == 8000 && $h['items'][1]['harga'] == 350000 && $h['items'][1]['qty'] === 2 && count($h['items']) === 2);

        $jumlah = Rab::count();
        $this->sebagaiMandala()->post(route('pengurus.simpan.rekomendasi.rab', $id), ['items' => [['kebutuhan' => 'Bibit <A&B>', 'id_akun' => 5, 'harga' => 8000, 'qty' => 100]]])->assertRedirect();
        $this->assertSame($jumlah + 1, Rab::count());
        $idRab = Rab::max('ID_RAB');
        $this->sebagaiMandala()->put(route('pengurus.rab.update', $idRab), ['items' => [['kebutuhan' => 'Tenda', 'id_akun' => 5, 'harga' => 9000, 'qty' => 3]]])->assertRedirect(route('pengurus.rab.detail', $idRab));
        $this->assertSame(['Tenda'], Rab::find($idRab)->detailRab->pluck('Nama_Kebutuhan')->all());
        $xlsx = $this->sebagaiMandala()->get(route('pengurus.rab.excel', Rab::max('ID_RAB')))->assertOk()->getContent();
        $this->assertStringStartsWith('PK', $xlsx);
    }

    public function test_catatan_dikirim_ke_gemini(): void
    {
        config(['services.gemini.api_key' => 'uji', 'services.gemini.model' => 'model-uji']);
        Http::fake(['generativelanguage.googleapis.com/*' => Http::response(['candidates' => [['content' => ['parts' => [['text' => '{"items":[{"kebutuhan":"Tenda","id_akun":5,"harga":350000,"qty":2}]}']]]]]])]);

        $this->sebagaiMandala()->post(route('pengurus.generate.rab.ai.post'), ['kegiatan_id' => Kegiatan::first()->ID_Kegiatan, 'catatan_biaya' => 'Tenda 2 unit'])
            ->assertViewHas('hasil', fn ($h) => $h['dari_ai'] && $h['items'][0]['kebutuhan'] === 'Tenda');
        Http::assertSent(fn ($r) => str_contains($r['contents'][0]['parts'][0]['text'], 'Tenda 2 unit'));
    }

    public function test_transaksi_draf_unggah_jurnal_dan_koreksi(): void
    {
        $url = route('pengurus.transaksi-lain.store', 'pemasukan');
        $awal = app(JurnalUmumService::class)->susun()->count();
        $this->assertSame(1, $awal);

        $this->sebagaiMandala()->post($url, ['aksi' => 'draf', 'tanggal' => '2026-12-24', 'jenis' => 'Danusan'])->assertSessionHasNoErrors();
        $t = TransaksiLain::firstOrFail();
        $this->assertTrue($t->isDraf());
        $this->assertSame($awal, app(JurnalUmumService::class)->susun()->count());
        $this->sebagaiMandala()->patch(route('pengurus.transaksi-lain.unggah', $t->ID_Transaksi_Lain))->assertSessionHas('error');

        $this->sebagaiMandala()->put(route('pengurus.transaksi-lain.update', $t->ID_Transaksi_Lain), [
            'aksi' => 'unggah', 'tanggal' => '2026-12-24', 'jenis' => 'Danusan', 'nominal' => 75000, 'id_akun_debit' => 1, 'id_akun_kredit' => 4,
            'bukti_nota' => UploadedFile::fake()->create('nota.pdf', 20, 'application/pdf'),
        ])->assertSessionHasNoErrors();
        $this->assertFalse($t->refresh()->isDraf());
        $this->assertSame($awal + 1, app(JurnalUmumService::class)->susun()->count());
        $this->sebagaiMandala()->get(route('pengurus.transaksi-lain.show', $t->ID_Transaksi_Lain))->assertOk()->assertSee('Buka Nota');
        $this->sebagaiMandala()->get(route('pengurus.jurnal-umum.index'))->assertOk()->assertSee('JU-T');

        $this->sebagaiMandala()->delete(route('pengurus.transaksi-lain.destroy', $t->ID_Transaksi_Lain))->assertSessionHas('error');
        $this->sebagaiMandala()->post(route('pengurus.transaksi-lain.koreksi', $t->ID_Transaksi_Lain))->assertRedirect();
        $koreksi = TransaksiLain::latest('ID_Transaksi_Lain')->first();
        $this->assertSame([4, 1], [$koreksi->ID_Akun_Debit, $koreksi->ID_Akun_Kredit]);
        $this->sebagaiMandala()->get(route('pengurus.transaksi-lain.edit', $koreksi->ID_Transaksi_Lain))->assertOk();
        $this->sebagaiMandala()->delete(route('pengurus.transaksi-lain.destroy', $koreksi->ID_Transaksi_Lain))->assertSessionHas('success');
    }

    public function test_akun_debet_dan_kredit_harus_berbeda_saat_unggah(): void
    {
        $this->sebagaiMandala()->post(route('pengurus.transaksi-lain.store', 'pengeluaran'), [
            'aksi' => 'unggah', 'tanggal' => '2026-12-24', 'jenis' => 'Acara', 'items' => [['nama' => 'Kue', 'harga' => 5000, 'qty' => 10]],
            'id_akun_debit' => 1, 'id_akun_kredit' => 1, 'bukti_nota' => UploadedFile::fake()->image('nota.jpg'),
        ])->assertSessionHasErrors('id_akun_kredit');
        $this->assertSame(0, TransaksiLain::count());
    }

    public function test_halaman_masuk_dan_daftar(): void
    {
        foreach (['/', '/login/mandala', '/login/volunteer', '/register/mandala', '/register/volunteer'] as $url) {
            $this->get($url)->assertOk();
        }

        $data = ['nama' => 'Baru', 'email' => 'baru@example.com', 'no_telpon' => '0812', 'password' => 'rahasia123', 'password_confirmation' => 'rahasia123'];
        $this->post('/register/volunteer', $data)->assertSessionHasErrors('setuju');
        $this->post('/register/volunteer', $data + ['setuju' => 1])->assertRedirect('/login/volunteer');
        $this->assertDatabaseHas('volunteer', ['Email' => 'baru@example.com']);
    }

    public function test_kelola_kegiatan_terbagi_per_halaman(): void
    {
        $this->sebagaiMandala()->get(route('pengurus.kegiatan.index'))->assertSee('aria-current="page">1<', false);

        foreach (range(1, 7) as $i) {
            Kegiatan::create(['ID_Mandala' => $this->mandala->ID_Mandala, 'Nama_Kegiatan' => 'Kegiatan uji '.$i, 'Kategori' => 'Uji', 'Tanggal_Kegiatan' => '2027-05-0'.$i, 'Lokasi' => 'Semarang', 'Kuota' => 5, 'Biaya' => 0]);
        }

        $this->sebagaiMandala()->get(route('pengurus.kegiatan.index', ['kategori' => 'Uji', 'page' => 2]))
            ->assertSee('Menampilkan 6 sampai 7 dari 7 data')->assertSee('kategori=Uji&amp;page=1', false)
            ->assertSee('<strong>Kegiatan uji 1</strong>', false)->assertDontSee('<strong>Kegiatan uji 7</strong>', false);
    }

    public function test_tombol_bayar_konsisten_di_semua_halaman_volunteer(): void
    {
        $bayar = Pembayaran::where('Status', '!=', 'Lunas')->firstOrFail();
        $kegiatan = $bayar->pendaftaran->kegiatan;
        $instruksi = route('volunteer.pembayaran.instruksi', $bayar->ID_Pembayaran);
        $halaman = [route('volunteer.kegiatan'), route('volunteer.riwayat.pendaftaran'), route('volunteer.kegiatan.detail', $kegiatan->ID_Kegiatan)];
        $this->sebagaiVolunteer($bayar->pendaftaran->volunteer);

        $kegiatan->update(['Tanggal_Kegiatan' => today()]);
        foreach ([...$halaman, route('volunteer.pembayaran')] as $url) {
            $this->get($url)->assertOk()->assertSee('Menunggu pembayaran')->assertSee($instruksi);
        }

        $kegiatan->update(['Tanggal_Kegiatan' => today()->subDay()]);
        foreach ([...$halaman, route('volunteer.pembayaran')] as $url) {
            $this->get($url)->assertOk()->assertSee('Kedaluwarsa karena sudah lewat tanggal kegiatan.')->assertSee('tagihan ini tidak bisa dibayar lagi')->assertDontSee($instruksi);
        }
        $this->get(route('volunteer.dashboard'))->assertDontSee($instruksi)->assertSee('Kedaluwarsa')->assertDontSee('1 belum bayar');
        $this->get($instruksi)->assertRedirect(route('volunteer.pembayaran'))->assertSessionHas('error');
        $this->post(route('volunteer.pembayaran.regenerasi-snap', $bayar->ID_Pembayaran))->assertRedirect(route('volunteer.pembayaran'));
    }

    public function test_dashboard_volunteer_menampilkan_ringkasan_dan_pengumuman(): void
    {
        $bayar = Pembayaran::where('Status', '!=', 'Lunas')->firstOrFail();
        $pemilik = $bayar->pendaftaran->volunteer;

        $this->sebagaiVolunteer($pemilik)->get(route('volunteer.dashboard'))->assertOk()
            ->assertSee('Jangan lupa!')->assertSee(route('volunteer.pembayaran.instruksi', $bayar->ID_Pembayaran))
            ->assertSee('0 lunas · 1 belum bayar')->assertSee('Menunggu pembayaran');

        $baru = Volunteer::create(['Nama' => 'Tanpa Kegiatan', 'Email' => 'baru@example.com', 'Password' => 'x']);
        $this->sebagaiVolunteer($baru)->get(route('volunteer.dashboard'))->assertOk()->assertSee('Belum daftar')->assertSee('Lengkapi profilmu');
    }
}
