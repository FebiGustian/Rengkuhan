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
        ]);

        $transaksiQuery = TransaksiLain::query()
            ->with(['coa', 'items'])
            ->where('ID_Mandala', session('auth_id'));

        if (! empty($filters['tanggal_mulai'])) {
            $transaksiQuery->whereDate('Tanggal', '>=', $filters['tanggal_mulai']);
        }

        if (! empty($filters['tanggal_selesai'])) {
            $transaksiQuery->whereDate('Tanggal', '<=', $filters['tanggal_selesai']);
        }

        if (! empty($filters['tipe'])) {
            $transaksiQuery->where('Tipe', $filters['tipe']);
        }

        if (! empty($filters['search'])) {
            $keyword = $filters['search'];

            $transaksiQuery->where(function (Builder $query) use ($keyword): void {
                $query->where('Tipe', 'like', "%{$keyword}%")
                    ->orWhere('Jenis', 'like', "%{$keyword}%")
                    ->orWhere('Deskripsi', 'like', "%{$keyword}%")
                    ->orWhereHas('coa', function (Builder $coaQuery) use ($keyword): void {
                        $coaQuery->where('Nama_Akun', 'like', "%{$keyword}%")
                            ->orWhere('Jenis_Akun', 'like', "%{$keyword}%");

                        if (ctype_digit($keyword)) {
                            $coaQuery->orWhere('ID_Akun', (int) $keyword);
                        }
                    });
            });
        }

        $transaksiList = $transaksiQuery
            ->orderByDesc('Tanggal')
            ->orderByDesc('ID_Transaksi_Lain')
            ->paginate(15)
            ->withQueryString();

        return view('pengurus.transaksi-lain-index', [
            'transaksiList' => $transaksiList,
            'filters' => $filters,
            'nama' => session('auth_name'),
        ]);
    }

    public function create(string $tipe): View
    {
        abort_unless(in_array($tipe, ['pemasukan', 'pengeluaran'], true), 404);

        $posisi = $tipe === 'pemasukan' ? 'Debit' : 'Kredit';

        return view('pengurus.transaksi-lain-create', [
            'tipe' => $tipe,
            'posisi' => $posisi,
            'jenisList' => $this->jenisList($tipe),
            'oldItems' => old('items', [['nama' => '', 'harga' => '', 'qty' => '']]),
            'coaList' => Coa::query()->where('Posisi', $posisi)->orderBy('ID_Akun')->get(),
            'nama' => session('auth_name'),
        ]);
    }

    public function storeJenis(Request $request, string $tipe): JsonResponse
    {
        abort_unless(in_array($tipe, ['pemasukan', 'pengeluaran'], true), 404);

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:50'],
        ]);
        $nama = trim($validated['nama']);

        if ($nama === '') {
            return response()->json(['message' => 'Nama jenis wajib diisi.'], 422);
        }

        $jenisTerdaftar = collect($this->jenisList($tipe))->first(
            fn (string $jenis): bool => mb_strtolower($jenis) === mb_strtolower($nama)
        );

        if ($jenisTerdaftar !== null) {
            return response()->json(['nama' => $jenisTerdaftar, 'sudah_ada' => true]);
        }

        $jenis = JenisTransaksiLain::create([
            'ID_Mandala' => session('auth_id'),
            'Tipe' => $tipe,
            'Nama' => $nama,
        ]);

        return response()->json(['nama' => $jenis->Nama, 'sudah_ada' => false], 201);
    }

    public function store(Request $request, string $tipe): RedirectResponse
    {
        abort_unless(in_array($tipe, ['pemasukan', 'pengeluaran'], true), 404);

        $posisi = $tipe === 'pemasukan' ? 'Debit' : 'Kredit';
        $jenisList = $this->jenisList($tipe);
        $isAcara = $tipe === 'pengeluaran' && mb_strtolower((string) $request->input('jenis')) === 'acara';

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis' => ['required', Rule::in($jenisList)],
            'nominal' => ['nullable', Rule::requiredIf(! $isAcara), 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
            'items' => [$isAcara ? 'required' : 'nullable', 'array', 'min:1', 'max:50'],
            'items.*.nama' => [Rule::requiredIf($isAcara), 'string', 'max:150'],
            'items.*.harga' => [Rule::requiredIf($isAcara), 'numeric', 'min:0.01', 'max:9999999999999.99'],
            'items.*.qty' => [Rule::requiredIf($isAcara), 'integer', 'min:1', 'max:1000000'],
            'id_akun' => ['required', 'integer', Rule::exists('coa', 'ID_Akun')->where('Posisi', $posisi)],
            'bukti_nota' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'id_akun.exists' => 'Pilih akun COA dengan posisi jurnal yang sesuai jenis transaksi.',
            'bukti_nota.required' => 'Bukti nota transaksi wajib diunggah.',
            'bukti_nota.image' => 'Bukti transaksi harus berupa gambar.',
            'bukti_nota.mimes' => 'Bukti transaksi harus berformat JPG, JPEG, PNG, atau WEBP.',
            'bukti_nota.max' => 'Ukuran bukti transaksi maksimal 5 MB.',
        ]);

        $jenis = $validated['jenis'];
        $items = $isAcara ? collect($validated['items'])->map(fn (array $item): array => [
            'Nama_Barang' => $item['nama'],
            'Harga_Barang' => $item['harga'],
            'Qty' => (int) $item['qty'],
            'Total' => round((float) $item['harga'] * (int) $item['qty'], 2),
        ])->values()->all() : [];
        $nominal = $isAcara
            ? round(array_sum(array_column($items, 'Total')), 2)
            : (float) $validated['nominal'];

        if ($nominal > 9999999999999.99) {
            return back()->withErrors(['items' => 'Total harga barang melebihi batas nominal transaksi.'])->withInput();
        }

        $path = $request->file('bukti_nota')->store('transaksi-lain', 'public');

        try {
            DB::transaction(function () use ($validated, $tipe, $posisi, $path, $jenis, $isAcara, $nominal, $items): void {
                $transaksi = TransaksiLain::create([
                    'ID_Mandala' => session('auth_id'),
                    'ID_Akun' => $validated['id_akun'],
                    'Tanggal' => $validated['tanggal'],
                    'Tipe' => $tipe,
                    'Jenis' => $jenis,
                    'Nama_Barang' => $isAcara ? $items[0]['Nama_Barang'] : null,
                    'Harga_Barang' => $isAcara ? $items[0]['Harga_Barang'] : null,
                    'Qty' => $isAcara ? $items[0]['Qty'] : null,
                    'Posisi' => $posisi,
                    'Nominal' => $nominal,
                    'Deskripsi' => $validated['deskripsi'] ?? null,
                    'Bukti_Nota' => $path,
                ]);

                if ($isAcara) {
                    $transaksi->items()->createMany($items);
                }
            });
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($path);

            throw $exception;
        }

        return redirect()->route('pengurus.transaksi-lain.index')
            ->with('success', 'Transaksi berhasil disimpan.');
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
