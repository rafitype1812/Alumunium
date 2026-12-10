@extends('layouts.storefront')

@section('title', 'Masuk Pelanggan - Barokah Alumunium')

@section('content')
    <section class="mx-auto max-w-md px-4 py-12">
        <div class="rounded-2xl border border-slate-200 bg-white p-6 sm:p-8 shadow-sm">
            <div class="mb-6 text-center">
                <x-logo-barokah size="lg" class="mx-auto mb-3" />
                <h1 class="text-xl font-extrabold text-slate-900">Masuk Akun Pelanggan</h1>
                <p class="mt-1 text-xs text-slate-500">Lihat riwayat pesanan dan simpan data pengiriman Anda.</p>
            </div>

            <form action="{{ route('pelanggan.login.submit') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                           placeholder="pelanggan@barokah.test"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1">Kata Sandi</label>
                    <input id="password" type="password" name="password" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-blue-600 focus:outline-none">
                </div>

                <label class="flex items-center gap-2 text-xs text-slate-600">
                    <input type="checkbox" name="remember" class="rounded border-slate-300 text-blue-700">
                    <span>Ingat saya di perangkat ini</span>
                </label>

                <button type="submit"
                        class="w-full rounded-xl bg-blue-700 px-5 py-3 text-sm font-bold text-white hover:bg-blue-800 transition">
                    Masuk
                </button>
            </form>

            <div class="mt-6 border-t border-slate-100 pt-4 text-center text-xs text-slate-600">
                Belum punya akun?
                <a href="{{ route('pelanggan.register') }}" class="font-bold text-blue-700 hover:underline">Daftar Pelanggan</a>
            </div>
        </div>
    </section>
@endsection
