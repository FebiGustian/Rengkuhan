<?php

namespace App\Http\Controllers;

use App\Models\Mandala;
use App\Models\Volunteer;
use App\Services\IngatLoginService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function __construct(private readonly IngatLoginService $ingatLogin) {}

    private function redirectJikaSudahMasuk(): ?RedirectResponse
    {
        return match (session('auth_id') ? session('auth_role') : null) {
            'mandala' => redirect()->route('pengurus.dashboard'),
            'volunteer' => redirect()->route('volunteer.dashboard'),
            default => null,
        };
    }

    public function showRoleSelection()
    {
        return $this->redirectJikaSudahMasuk() ?? view('home');
    }

    public function selectRole(Request $request)
    {
        $request->validate([
            'role' => 'required|in:mandala,volunteer',
        ]);

        return redirect('/login/'.$request->role);
    }

    public function showLogin(string $role)
    {
        abort_unless(in_array($role, ['mandala', 'volunteer']), 404);
        $roleLabel = $role === 'mandala' ? 'Mandala' : 'Volunteer';

        return $this->redirectJikaSudahMasuk() ?? view('login', compact('roleLabel', 'role'));
    }

    public function login(Request $request, string $role): RedirectResponse
    {
        abort_unless(in_array($role, ['mandala', 'volunteer']), 404);

        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if ($role === 'mandala') {
            $user = Mandala::where('Email', $request->email)->first();
        } else {
            $user = Volunteer::where('Email', $request->email)->first();
        }

        if (! $user || ! Hash::check($request->password, $user->Password)) {
            return back()->withErrors([
                'login' => 'Email atau kata sandi yang kamu masukkan salah.',
            ])->onlyInput('email');
        }

        if ($role === 'mandala' && $user->Status_Verifikasi !== Mandala::STATUS_APPROVED) {
            $message = $user->Status_Verifikasi === Mandala::STATUS_PENDING
                ? 'Akun Mandala kamu masih menunggu verifikasi Mandala yang sudah aktif.'
                : 'Permohonan akun Mandala kamu ditolak. Silakan hubungi Mandala yang meninjau jika perlu informasi lebih lanjut.';

            return back()->withErrors(['login' => $message])->onlyInput('email');
        }

        if ($user instanceof Mandala && ! $user->Status_Aktif) {
            return back()->withErrors(['login' => 'Akun Mandala kamu sedang nonaktif. Hubungi Mandala lain untuk mengaktifkannya kembali.'])->onlyInput('email');
        }

        $request->session()->regenerate();
        $this->ingatLogin->isiSesi($role, $user);

        if ($request->boolean('ingat')) {
            $this->ingatLogin->ingat($role, $user);
        }

        if ($role === 'mandala') {
            return redirect()->route('pengurus.dashboard')->with('success', 'Selamat datang kembali di Dashboard Mandala!');
        }

        return redirect()->route('volunteer.dashboard')->with('success', 'Selamat datang kembali di Komunitas Rengkuhan!');
    }

    public function showRegisterVolunteer()
    {
        return view('register', [
            'role' => 'volunteer',
            'roleLabel' => 'Volunteer',
        ]);
    }

    public function registerVolunteer(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:volunteer,Email',
            'no_telpon' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'setuju' => 'accepted',
        ], [
            'setuju.accepted' => 'Centang persetujuan untuk melanjutkan.',
            'nama.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'no_telpon.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        Volunteer::create([
            'Nama' => $validated['nama'],
            'Email' => $validated['email'],
            'No_Telpon' => $validated['no_telpon'],
            'Password' => Hash::make($validated['password']),
        ]);

        return redirect('/login/volunteer')
            ->with('success', 'Pendaftaran akun volunteer berhasil! Silakan masuk dengan akun kamu.');
    }

    public function showRegisterMandala()
    {
        return view('register', [
            'role' => 'mandala',
            'roleLabel' => 'Mandala (Pengurus)',
        ]);
    }

    public function registerMandala(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email|max:150|unique:mandala,Email',
            'no_telpon' => 'required|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'setuju' => 'accepted',
        ], [
            'setuju.accepted' => 'Centang persetujuan untuk melanjutkan.',
            'nama.required' => 'Nama pengurus wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar sebagai Mandala.',
            'no_telpon.required' => 'Nomor WhatsApp / telepon wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        Mandala::create([
            'Nama' => $validated['nama'],
            'Email' => $validated['email'],
            'No_Telpon' => $validated['no_telpon'],
            'Jabatan' => 'Pengurus',
            'Password' => Hash::make($validated['password']),
            'Status_Verifikasi' => Mandala::STATUS_PENDING,
        ]);

        return redirect('/login/mandala')
            ->with('success', 'Permohonan akun Mandala berhasil dikirim. Kamu bisa login setelah diverifikasi Mandala yang sudah aktif.');
    }

    public function logout(Request $request)
    {
        $this->ingatLogin->lupakan($request);
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('info', 'Kamu telah berhasil keluar.');
    }
}
