@props(['status'])

@php
    $normalized = strtoupper($status ?? '');
    $style = match($normalized) {
        'DIBUAT' => 'bg-amber-50 text-amber-700 border-amber-200/70',
        'DIJEMPUT', 'DIPROSES', 'DI JALAN' => 'bg-orange-50 text-[#EA580C] border-orange-200/70',
        'TRANSIT' => 'bg-blue-50 text-blue-700 border-blue-200/70',
        'DIANTAR' => 'bg-purple-50 text-purple-700 border-purple-200/70',
        'TERKIRIM', 'SUKSES', 'TERSEDIA' => 'bg-emerald-50 text-emerald-700 border-emerald-200/70',
        'BATAL', 'TIDAK AKTIF' => 'bg-rose-50 text-rose-700 border-rose-200/70',
        default => 'bg-gray-50 text-gray-700 border-gray-200/70',
    };
@endphp

<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-medium border {{ $style }}">
    {{ $status }}
</span>
