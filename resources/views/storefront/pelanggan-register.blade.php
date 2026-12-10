@extends('layouts.storefront')

@section('title', 'Daftar Pelanggan - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-lg px-4 py-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-6 text-center">
                <x-logo-barokah size="lg" class="mx-auto mb-3" />
                <h1 class="text-xl font-extrabold text-slate-900">Daftar Akun Pelanggan</h1>
                <p class="mt-1 text-xs text-slate-500">Buat akun untuk mempermudah pemesanan dan pemantauan status.</p>
            </div>

            <form action="{{ route('pelanggan.register.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="nama_pelanggan" class="block text-sm font-semibold text-slate-700 mb-1">Nama Lengkap</label>
                    <input id="nama_pelanggan" type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                        <input id="email" type="email" name="email" value="{{ old('email') }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label for="no_telepon" class="block text-sm font-semibold text-slate-700 mb-1">No. Telepon / WA</label>
                        <input id="no_telepon" type="text" name="no_telepon" value="{{ old('no_telepon') }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label for="alamat" class="block text-sm font-semibold text-slate-700 mb-1">Alamat Lengkap</label>
                    <textarea id="alamat" name="alamat" rows="2" required
                              class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">{{ old('alamat') }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                        <input id="password" type="password" name="password" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                    </div>
                    <div>
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                    </div>
                </div>

                <button type="submit"
                        class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 transition">
                    Daftar Sekarang
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center text-xs text-slate-600">
                Sudah memiliki akun?
                <a href="{{ route('pelanggan.login') }}" class="font-bold text-blue-700 hover:underline">Masuk</a>
            </div>
        </div>
    </section>
@endsection
