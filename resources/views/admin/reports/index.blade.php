<x-admin-layout title="Laporan Pengiriman - KirimCepat Admin">
    <div class="space-y-6">

        {{-- Top Header (Halaman 11 PDF) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Laporan pengiriman</h1>
                <p class="text-slate-500 text-sm mt-0.5">Ringkasan performa dan pendapatan logistik Jawa Timur.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports.export', ['range' => $range, 'start_date' => request('start_date'), 'end_date' => request('end_date')]) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-[#F26722] rounded-xl text-xs font-bold text-white hover:bg-[#d95616] transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Unduh Laporan (CSV)
                </a>
            </div>
        </div>

        {{-- Period Tabs & Date Filter --}}
        <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.reports.index', ['range' => '7days']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === '7days' ? 'bg-[#FFF4ED] text-[#F26722] border border-orange-200' : 'text-slate-600 hover:bg-slate-50' }}">
                    7 Hari Terakhir
                </a>
                <a href="{{ route('admin.reports.index', ['range' => 'this_month']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === 'this_month' ? 'bg-[#FFF4ED] text-[#F26722] border border-orange-200' : 'text-slate-600 hover:bg-slate-50' }}">
                    Bulan Ini
                </a>
                <a href="{{ route('admin.reports.index', ['range' => '30days']) }}" class="px-3.5 py-1.5 rounded-xl text-xs font-bold transition {{ $range === '30days' ? 'bg-[#FFF4ED] text-[#F26722] border border-orange-200' : 'text-slate-600 hover:bg-slate-50' }}">
                    30 Hari Terakhir
                </a>
            </div>

            <form method="GET" action="{{ route('admin.reports.index') }}" class="flex items-center gap-2 text-xs">
                <input type="hidden" name="range" value="custom">
                <span class="text-slate-400 font-medium">Kustom:</span>
                <input type="date" name="start_date" value="{{ request('start_date', $startDate->toDateString()) }}" class="py-1 px-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700">
                <span class="text-slate-400">s/d</span>
                <input type="date" name="end_date" value="{{ request('end_date', $endDate->toDateString()) }}" class="py-1 px-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700">
                <button type="submit" class="px-3 py-1 bg-slate-900 text-white font-bold rounded-lg hover:bg-slate-800 transition">
                    Pilih
                </button>
            </form>
        </div>

        {{-- 3 Summary Cards (Halaman 11 PDF) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Total Pengiriman --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Total pengiriman</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalCount) }}</span>
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">Paket</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Seluruh resi yang dibuat pada periode ini</div>
            </div>

            {{-- Total Pendapatan --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Total pendapatan</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-2xl sm:text-3xl font-extrabold text-[#F26722] truncate">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Akumulasi ongkos kirim seluruh pesanan</div>
            </div>

            {{-- Tingkat Keberhasilan --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Tingkat keberhasilan</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ $successRate }}%</span>
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">{{ $deliveredCount }} terkirim</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">{{ $inProgressCount }} paket sedang dalam proses pengantaran</div>
            </div>
        </div>

        {{-- Callout Banner (Halaman 11 PDF) --}}
        <div class="p-5 rounded-2xl bg-[#FFF4ED] border border-orange-200 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#F26722] text-white flex items-center justify-center font-extrabold shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </div>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Pengiriman terus bergerak</h3>
                    <p class="text-xs text-slate-600 mt-0.5">
                        {{ $successRate }}% paket berhasil terkirim tepat waktu. Pastikan kurir selalu memperbarui titik lokasi logistik.
                    </p>
                </div>
            </div>
            <a href="{{ route('admin.couriers.index') }}" class="px-4 py-2 bg-white text-[#F26722] border border-orange-200 rounded-xl text-xs font-bold hover:bg-orange-50 transition self-start sm:self-auto shrink-0 shadow-2xs">
                Pantau Armada Kurir →
            </a>
        </div>

        {{-- Grafik Volume Harian & Ringkasan --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h2 class="text-sm font-bold text-slate-900">Aktivitas volume harian</h2>
                    <p class="text-xs text-slate-400">Jumlah paket terkirim vs dalam proses per hari</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold">
                    <span class="flex items-center gap-1.5 text-emerald-700">
                        <span class="w-2.5 h-2.5 rounded-sm bg-emerald-500"></span> Terkirim
                    </span>
                    <span class="flex items-center gap-1.5 text-orange-700">
                        <span class="w-2.5 h-2.5 rounded-sm bg-[#F26722]"></span> Dalam Proses
                    </span>
                </div>
            </div>

            @php
                $maxDaily = 1;
                foreach($dailyData as $d) {
                    if($d['total'] > $maxDaily) $maxDaily = $d['total'];
                }
            @endphp
            <div class="h-44 flex items-end justify-between gap-2 pt-4 px-2 overflow-x-auto">
                @foreach($dailyData as $dayItem)
                    @php
                        $tot = $dayItem['total'];
                        $del = $dayItem['delivered'];
                        $prog = $dayItem['in_progress'];
                        $heightPercent = max(10, round(($tot / $maxDaily) * 100));
                        $delPercent = $tot > 0 ? round(($del / $tot) * 100) : 0;
                        $progPercent = 100 - $delPercent;
                    @endphp
                    <div class="flex-1 min-w-[36px] flex flex-col items-center gap-1.5 group">
                        <span class="text-[10px] font-bold text-slate-500 opacity-0 group-hover:opacity-100 transition whitespace-nowrap">
                            {{ $tot }} pkt
                        </span>
                        <div class="w-full bg-slate-100 rounded-t-lg overflow-hidden flex flex-col justify-end transition-all duration-300" style="height: {{ $heightPercent }}%;">
                            @if($del > 0)
                                <div class="w-full bg-emerald-500" style="height: {{ $delPercent }}%;"></div>
                            @endif
                            @if($prog > 0)
                                <div class="w-full bg-[#F26722]" style="height: {{ $progPercent }}%;"></div>
                            @endif
                        </div>
                        <span class="text-[10px] font-semibold text-slate-500 mt-1 whitespace-nowrap">{{ $dayItem['date'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Tabel Rekapitulasi Harian (Halaman 11 PDF) --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="p-5 border-b border-slate-100">
                <h2 class="text-base font-bold text-slate-900">Rekapitulasi harian</h2>
                <p class="text-xs text-slate-400">Rincian performa pergerakan barang dan pendapatan harian</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-4">Tanggal</th>
                            <th class="py-3.5 px-4">Total Paket</th>
                            <th class="py-3.5 px-4">Terkirim</th>
                            <th class="py-3.5 px-4">Dalam Proses</th>
                            <th class="py-3.5 px-4">Total Pendapatan</th>
                            <th class="py-3.5 px-4 text-right">Tingkat Sukses</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($dailyRecap as $row)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-bold text-slate-900 whitespace-nowrap">
                                    {{ $row['date'] }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-bold text-slate-800">
                                    {{ $row['total'] }} paket
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-emerald-600 font-semibold">
                                    {{ $row['delivered'] }} paket
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-amber-600 font-semibold">
                                    {{ $row['in_progress'] }} paket
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-bold text-slate-800">
                                    Rp {{ number_format($row['revenue'], 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <span class="inline-flex px-2.5 py-0.5 rounded-full font-extrabold text-[11px] {{ $row['success_rate'] >= 80 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ $row['success_rate'] }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                    Tidak ada data untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</x-admin-layout>
