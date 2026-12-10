<?php

namespace App\Http\Controllers;

use App\Models\Pelanggan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PelangganAuthController extends Controller
{
    public function showLogin(): View|RedirectResponse
    {
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('pelanggan.pesanan');
        }

        return view('storefront.pelanggan-login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::guard('pelanggan')->attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            return redirect()->intended(route('pelanggan.pesanan'))
                ->with('success', 'Selamat datang kembali!');
        }

        return back()
            ->withErrors(['email' => 'Email atau kata sandi tidak cocok.'])
            ->onlyInput('email');
    }

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::guard('pelanggan')->check()) {
            return redirect()->route('pelanggan.pesanan');
        }

        return view('storefront.pelanggan-register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_pelanggan' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pelanggan,email'],
            'no_telepon' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:1000'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $pelanggan = Pelanggan::query()->create($validated);

        Auth::guard('pelanggan')->login($pelanggan);
        $request->session()->regenerate();

        return redirect()->route('pelanggan.pesanan')
            ->with('success', 'Akun pelanggan berhasil dibuat.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('pelanggan')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('beranda')
            ->with('success', 'Anda telah keluar dari akun pelanggan.');
    }

    public function riwayatPesanan(): View|RedirectResponse
    {
        $pelanggan = Auth::guard('pelanggan')->user();
        if (! $pelanggan) {
            return redirect()->route('pelanggan.login');
        }

        $pesanans = $pelanggan->pesanan()
            ->with(['pembayaran', 'detailPesanan.barang'])
            ->latest('tanggal_pesanan')
            ->paginate(10);

        return view('storefront.pelanggan-pesanan', [
            'pelanggan' => $pelanggan,
            'pesanans' => $pesanans,
        ]);
    }
}
