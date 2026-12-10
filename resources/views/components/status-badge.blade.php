@props(['status'])

@php
    $classes = match ($status) {
        'Tersedia', 'Lunas', 'Selesai' => 'bg-emerald-50 text-emerald-700 ring-1 ring-inset ring-emerald-600/20',
        'Stok Terbatas', 'Menunggu Verifikasi' => 'bg-amber-50 text-amber-700 ring-1 ring-inset ring-amber-600/20',
        'Proses' => 'bg-blue-50 text-blue-700 ring-1 ring-inset ring-blue-600/20',
        'Habis', 'Ditolak' => 'bg-rose-50 text-rose-700 ring-1 ring-inset ring-rose-600/20',
        default => 'bg-slate-100 text-slate-700 ring-1 ring-inset ring-slate-600/20',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold '.$classes]) }}>
    {{ $status }}
</span>
