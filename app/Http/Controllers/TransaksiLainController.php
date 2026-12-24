<?php

namespace App\Http\Controllers;

use App\Models\Coa;
use App\Models\JenisTransaksiLain;
use App\Models\TransaksiLain;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Throwable;

class TransaksiLainController extends Controller
{
    private const JENIS_PEMASUKAN = ['Pendapatan Donasi', 'Danusan'];

    private const JENIS_PENGELUARAN = ['Acara', 'Pengeluaran Donasi'];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date', 'after_or_equal:tanggal_mulai'],
            'search' => ['nullable', 'string', 'max:100'],
            'tipe' => ['nullable', Rule::in(['pemasukan', 'pengeluaran'])],
            'status' => ['nullable', Rule::in([TransaksiLain::STATUS_DRAF, TransaksiLain::STATUS_TERUNGGAH])],
        ]);

        $transaksiList = TransaksiLain::query()
            ->where('ID_Mandala', session('auth_id'))
            ->when($filters['tanggal_mulai'] ?? null, fn (Builder $query, $tanggal) => $query->whereDate('Tanggal', '>=', $tanggal))
            ->when($filters['tanggal_selesai'] ?? null, fn (Builder $query, $tanggal) => $query->whereDate('Tanggal', '<=', $tanggal))
            ->when($filters['tipe'] ?? null, fn (Builder $query, $tipe) => $query->where('Tipe', $tipe))
            ->when($filters['status'] ?? null, fn (Builder $query, $status) => $query->where('Status', $status))
            ->when($filters['search'] ?? null, function (Builder $query, string $kata): void {
                $cariAkun = fn (Builder $akun) => $akun->where('Nama_Akun', 'like', "%{$kata}%")->orWhere('No_Akun', 'like', "{$kata}%");
                $query->where(fn (Builder $grup) => $grup
                    ->where('Jenis', 'like', "%{$kata}%")
                    ->orWhere('Deskripsi', 'like', "%{$kata}%")
                    ->orWhereHas('akunDebit', $cariAkun)
                    ->orWhereHas('akunKredit', $cariAkun));
            })
            ->orderByDesc('Tanggal')
            ->orderByDesc('ID_Transaksi_Lain')
            ->paginate(10)
            ->withQueryString();

        $jumlahStatus = TransaksiLain::where('ID_Mandala', session('auth_id'))
            ->selectRaw('Status, count(*) as jumlah')->groupBy('Status')->pluck('jumlah', 'Status');

        return view('pengurus.transaksi-lain-index', [
            'transaksiList' => $transaksiList,
            'jumlahDraf' => $jumlahStatus[TransaksiLain::STATUS_DRAF] ?? 0,
            'jumlahTerunggah' => $jumlahStatus[TransaksiLain::STATUS_TERUNGGAH] ?? 0,
            'filters' => $filters,
            'nama' => session('auth_name'),
        ]);
    }

    public function show(int $id): View
    {
        return view('pengurus.transaksi-lain-detail', [
            'transaksi' => $this->milikSaya($id)->load(['akunDebit', 'akunKredit', 'items', 'mandala']),
            'nama' => session('auth_name'),
        ]);
    }

    public function create(string $tipe): View
    {
        abort_unless(in_array($tipe, ['pemasukan', 'pengeluaran'], true), 404);

        return $this->formulir($tipe, null);
    }

    public function edit(int $id): View|RedirectResponse
    {
        $transaksi = $this->milikSaya($id);

        if (! $transaksi->isDraf()) {
            return $this->tolakUbah($transaksi);
        }

        return $this->formulir($transaksi->Tipe, $transaksi->load('items'));
    }

    public function store(Request $request, string $tipe): RedirectResponse
    {
        abort_unless(in_array($tipe, ['pemasukan', 'pengeluaran'], true), 404);

        return $this->simpan($request, $tipe, new TransaksiLain(['ID_Mandala' => session('auth_id'), 'Tipe' => $tipe]));
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $transaksi = $this->milikSaya($id);

        return $transaksi->isDraf() ? $this->simpan($request, $transaksi->Tipe, $transaksi) : $this->tolakUbah($transaksi);
    }

    public function unggah(int $id): RedirectResponse
    {
        $transaksi = $this->milikSaya($id);

        if (! $transaksi->isDraf()) {
            return $this->tolakUbah($transaksi);
        }

        if (! $transaksi->siapDiunggah()) {
            return redirect()->route('pengurus.transaksi-lain.edit', $id)
                ->with('error', 'Transaksi belum lengkap. Isi nominal, akun debet, akun kredit, dan nota sebelum mengunggah.');
        }

        $transaksi->update(['Status' => TransaksiLain::STATUS_TERUNGGAH]);

        return redirect()->route('pengurus.transaksi-lain.show', $id)->with('success', 'Transaksi terunggah dan sudah masuk Jurnal Umum.');
    }

    /** Transaksi terunggah tidak diubah. Koreksinya berupa draf baru dengan akun debet dan kredit dibalik. */
    public function koreksi(int $id): RedirectResponse
    {
        $asal = $this->milikSaya($id);
        abort_if($asal->isDraf(), 404);

        $koreksi = TransaksiLain::create([
            'ID_Mandala' => $asal->ID_Mandala,
            'Tanggal' => today(),
            'Tipe' => $asal->Tipe === 'pemasukan' ? 'pengeluaran' : 'pemasukan',
            'Jenis' => 'Koreksi',
            'Nominal' => $asal->Nominal,
            'Deskripsi' => mb_substr('Koreksi transaksi '.$asal->Jenis.' tanggal '.$asal->Tanggal->format('d/m/Y').' (JU-T'.str_pad((string) $id, 4, '0', STR_PAD_LEFT).')', 0, 1000),
            'ID_Akun_Debit' => $asal->ID_Akun_Kredit,
            'ID_Akun_Kredit' => $asal->ID_Akun_Debit,
            'Status' => TransaksiLain::STATUS_DRAF,
        ]);

        return redirect()->route('pengurus.transaksi-lain.edit', $koreksi->ID_Transaksi_Lain)
            ->with('success', 'Draf koreksi dibuat dengan akun debet dan kredit yang dibalik. Lampirkan bukti, lalu unggah.');
    }

    public function destroy(int $id): RedirectResponse
    {
        $transaksi = $this->milikSaya($id);

        if (! $transaksi->isDraf()) {
            return $this->tolakUbah($transaksi);
        }

        $transaksi->delete();

        if ($transaksi->Bukti_Nota) {
            Storage::disk('public')->delete($transaksi->Bukti_Nota);
        }

        return redirect()->route('pengurus.transaksi-lain.index')->with('success', 'Draf transaksi berhasil dihapus.');
    }

    public function storeJenis(Request $request, string $tipe): JsonResponse
    {
        abort_unless(in_array($tipe, ['pemasukan', 'pengeluaran'], true), 404);

        $validated = $request->validate(['nama' => ['required', 'string', 'max:50']]);
        $nama = trim($validated['nama']);

        $jenisTerdaftar = collect($this->jenisList($tipe))->first(
            fn (string $jenis): bool => mb_strtolower($jenis) === mb_strtolower($nama)
        );

        if ($jenisTerdaftar !== null) {
            return response()->json(['nama' => $jenisTerdaftar, 'sudah_ada' => true]);
        }

        $jenis = JenisTransaksiLain::create(['ID_Mandala' => session('auth_id'), 'Tipe' => $tipe, 'Nama' => $nama]);

        return response()->json(['nama' => $jenis->Nama, 'sudah_ada' => false], 201);
    }

    private function milikSaya(int $id): TransaksiLain
    {
        return TransaksiLain::where('ID_Mandala', session('auth_id'))->findOrFail($id);
    }

    private function tolakUbah(TransaksiLain $transaksi): RedirectResponse
    {
        return redirect()->route('pengurus.transaksi-lain.show', $transaksi->ID_Transaksi_Lain)
            ->with('error', 'Transaksi yang sudah terunggah tidak dapat diubah atau dihapus. Gunakan tombol Buat Koreksi.');
    }

    private function formulir(string $tipe, ?TransaksiLain $transaksi): View
    {
        return view('pengurus.transaksi-lain-create', [
            'tipe' => $tipe,
            'transaksi' => $transaksi,
            'jenisList' => array_values(array_unique([...$this->jenisList($tipe), ...array_filter([$transaksi?->Jenis])])),
            'itemAwal' => old('items', $transaksi?->daftarBarang()->all() ?: [['nama' => '', 'harga' => '', 'qty' => '']]),
            'coaList' => Coa::urutAkun()->get(),
            'nama' => session('auth_name'),
        ]);
    }

    private function simpan(Request $request, string $tipe, TransaksiLain $transaksi): RedirectResponse
    {
        $unggah = $request->input('aksi') === 'unggah';
        $wajib = $unggah ? 'required' : 'nullable';
        $isAcara = $tipe === 'pengeluaran' && mb_strtolower((string) $request->input('jenis')) === 'acara';
        $wajibBarang = $unggah && $isAcara ? 'required' : 'nullable';
        $jenisList = [...$this->jenisList($tipe), ...array_filter([$transaksi->Jenis])];

        $data = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', Rule::in($jenisList)],
            'nominal' => [$isAcara ? 'nullable' : $wajib, 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'items' => [$wajibBarang, 'array', 'max:50'],
            'items.*.nama' => [$wajibBarang, 'string', 'max:150'],
            'items.*.harga' => [$wajibBarang, 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'items.*.qty' => [$wajibBarang, 'integer', 'min:1', 'max:1000000'],
            'id_akun_debit' => [$wajib, 'integer', 'exists:coa,ID_Akun'],
            'id_akun_kredit' => [$wajib, 'integer', 'exists:coa,ID_Akun', 'different:id_akun_debit'],
            'bukti_nota' => [$transaksi->Bukti_Nota ? 'nullable' : $wajib, 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
        ], [
            'id_akun_kredit.different' => 'Akun debet dan akun kredit harus berbeda.',
            'bukti_nota.required' => 'Bukti nota wajib dilampirkan sebelum transaksi diunggah.',
            'bukti_nota.mimes' => 'Bukti nota harus berformat JPG, JPEG, PNG, WEBP, atau PDF.',
            'bukti_nota.max' => 'Ukuran bukti nota maksimal 5 MB.',
        ]);

        // Pada draf, baris barang yang belum lengkap diabaikan.
        $items = $isAcara ? collect($data['items'] ?? [])
            ->filter(fn (array $item): bool => filled($item['nama'] ?? null) && filled($item['harga'] ?? null) && filled($item['qty'] ?? null))
            ->map(fn (array $item): array => [
                'Nama_Barang' => $item['nama'],
                'Harga_Barang' => $item['harga'],
                'Qty' => (int) $item['qty'],
                'Total' => round((float) $item['harga'] * (int) $item['qty'], 2),
            ])->values()->all() : [];
        $nominal = $isAcara ? round(array_sum(array_column($items, 'Total')), 2) : (float) ($data['nominal'] ?? 0);

        if ($nominal > 9999999999999.99) {
            return back()->withErrors(['items' => 'Total harga barang melebihi batas nominal transaksi.'])->withInput();
        }

        $notaLama = $transaksi->Bukti_Nota;
        $notaBaru = $request->hasFile('bukti_nota') ? $request->file('bukti_nota')->store('transaksi-lain', 'public') : null;

        try {
            DB::transaction(function () use ($transaksi, $data, $items, $nominal, $notaBaru, $notaLama, $unggah): void {
                $transaksi->fill([
                    'Tanggal' => $data['tanggal'],
                    'Jenis' => $data['jenis'],
                    'Nama_Barang' => null,
                    'Harga_Barang' => null,
                    'Qty' => null,
                    'Nominal' => $nominal,
                    'Deskripsi' => $data['deskripsi'] ?? null,
                    'ID_Akun_Debit' => $data['id_akun_debit'] ?? null,
                    'ID_Akun_Kredit' => $data['id_akun_kredit'] ?? null,
                    'Bukti_Nota' => $notaBaru ?? $notaLama,
                    'Status' => $unggah ? TransaksiLain::STATUS_TERUNGGAH : TransaksiLain::STATUS_DRAF,
                ])->save();

                $transaksi->items()->delete();
                $transaksi->items()->createMany($items);
            });
        } catch (Throwable $exception) {
            if ($notaBaru) {
                Storage::disk('public')->delete($notaBaru);
            }

            throw $exception;
        }

        if ($notaBaru && $notaLama) {
            Storage::disk('public')->delete($notaLama);
        }

        return $unggah
            ? redirect()->route('pengurus.transaksi-lain.show', $transaksi->ID_Transaksi_Lain)->with('success', 'Transaksi terunggah dan sudah masuk Jurnal Umum.')
            : redirect()->route('pengurus.transaksi-lain.index', ['status' => TransaksiLain::STATUS_DRAF])->with('success', 'Transaksi disimpan sebagai draf.');
    }

    /**
     * @return array<int, string>
     */
    private function jenisList(string $tipe): array
    {
        $jenisDefault = $tipe === 'pemasukan' ? self::JENIS_PEMASUKAN : self::JENIS_PENGELUARAN;
        $jenisKustom = JenisTransaksiLain::query()
            ->where('ID_Mandala', session('auth_id'))
            ->where('Tipe', $tipe)
            ->orderBy('Nama')
            ->pluck('Nama')
            ->all();

        return array_values(array_unique([...$jenisDefault, ...$jenisKustom]));
    }
}
