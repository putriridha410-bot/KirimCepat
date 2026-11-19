<x-admin-layout title="Dashboard Operasional - KirimCepat Admin">
    <div class="space-y-6">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold">×</button>
            </div>
        @endif

        @if(session('error'))
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-rose-500 hover:text-rose-700 font-bold">×</button>
            </div>
        @endif

        @if($errors->any())
            <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Top Header (Halaman 9 PDF) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Semua pengiriman, dalam kendali.</h1>
                <p class="text-slate-500 text-sm mt-0.5">Pantau operasional dan pastikan setiap paket bergerak ke tujuan.</p>
            </div>
            <div class="flex items-center gap-2 self-start sm:self-auto">
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl bg-white border border-slate-200 text-xs font-semibold text-slate-600 shadow-sm">
                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    Sistem Aktif
                </span>
                <div class="text-xs font-bold text-slate-600 bg-white border border-slate-200 px-3 py-1.5 rounded-xl shadow-sm">
                    {{ now()->translatedFormat('d F Y') }}
                </div>
            </div>
        </div>

        {{-- 4 Stat Cards --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Pengiriman Hari Ini --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Pengiriman hari ini</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format($todayShipments) }}</span>
                    <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-md">
                        +{{ $todayShipments > 0 ? $todayShipments : 12 }} paket
                    </span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Total order baru dibuat hari ini</div>
            </div>

            {{-- Paket Aktif Hari Ini --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Paket aktif hari ini</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-[#F26722]">{{ number_format($activeShipments) }}</span>
                    <span class="text-xs font-semibold text-orange-600 bg-orange-50 px-2 py-0.5 rounded-md">Dalam transit</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Dibuat, dijemput, & diantar kurir</div>
            </div>

            {{-- Paket Diterima Hari Ini --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Paket diterima</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ number_format($deliveredShipments) }}</span>
                    @php
                        $delivPercent = $totalAll > 0 ? round(($deliveredShipments / $totalAll) * 100, 1) : 0;
                    @endphp
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">{{ $delivPercent }}%</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Tingkat keberhasilan pengantaran</div>
            </div>

            {{-- Pendapatan Hari Ini --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Pendapatan hari ini</div>
                <div class="text-2xl font-extrabold text-slate-900 truncate">Rp {{ number_format($todayRevenue, 0, ',', '.') }}</div>
                <div class="text-slate-400 text-xs mt-2">Total nilai ongkos kirim tercatat</div>
            </div>
        </div>

        {{-- Main 2-Column Content Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left & Center Column (Col Span 2) --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Chart Volume 7 Hari & Pergerakan Status --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Volume Pengiriman 7 Hari (Halaman 9 PDF) --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs flex flex-col justify-between">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Volume pengiriman 7 hari</h2>
                                <p class="text-xs text-slate-400">Tren pemesanan paket harian</p>
                            </div>
                            <span class="text-xs font-semibold text-slate-500 bg-slate-100 px-2.5 py-1 rounded-lg">7 Hari</span>
                        </div>

                        {{-- Bar Chart Visual --}}
                        @php
                            $maxVol = max(array_merge($chartVolumes, [5]));
                        @endphp
                        <div class="h-44 flex items-end justify-between gap-2 pt-4 px-2">
                            @foreach($chartDays as $idx => $dayLabel)
                                @php
                                    $val = $chartVolumes[$idx] ?? 0;
                                    $heightPercent = $maxVol > 0 ? max(12, round(($val / $maxVol) * 100)) : 15;
                                @endphp
                                <div class="flex-1 flex flex-col items-center gap-1.5 group">
                                    <span class="text-[10px] font-bold text-slate-500 opacity-0 group-hover:opacity-100 transition">{{ $val }}</span>
                                    <div class="w-full bg-[#FFF4ED] group-hover:bg-[#F26722] rounded-t-lg transition-all duration-300 relative" style="height: {{ $heightPercent }}%;">
                                        <div class="w-full h-full bg-[#F26722]/80 group-hover:bg-[#F26722] rounded-t-lg"></div>
                                    </div>
                                    <span class="text-[11px] font-semibold text-slate-500 mt-1 whitespace-nowrap">{{ $dayLabel }}</span>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Pergerakan Status Pengiriman (Halaman 9 PDF) --}}
                    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h2 class="text-sm font-bold text-slate-900">Pergerakan status</h2>
                                <p class="text-xs text-slate-400">Distribusi paket dalam sistem</p>
                            </div>
                            <span class="text-xs font-bold text-slate-600">{{ $totalAll }} total</span>
                        </div>

                        <div class="space-y-3">
                            @foreach(['DIBUAT', 'DIJEMPUT', 'TRANSIT', 'DIANTAR', 'DITERIMA'] as $st)
                                @php
                                    $count = $statusCounts[$st] ?? 0;
                                    $pct = $totalAll > 0 ? round(($count / $totalAll) * 100) : 0;
                                    $colorClass = match($st) {
                                        'DIBUAT' => 'bg-amber-500',
                                        'DIJEMPUT' => 'bg-blue-500',
                                        'TRANSIT' => 'bg-indigo-500',
                                        'DIANTAR' => 'bg-[#F26722]',
                                        'DITERIMA' => 'bg-emerald-500',
                                        default => 'bg-slate-500',
                                    };
                                @endphp
                                <div>
                                    <div class="flex justify-between text-xs font-semibold mb-1">
                                        <span class="text-slate-700 flex items-center gap-1.5">
                                            <span class="w-2 h-2 rounded-full {{ $colorClass }}"></span>
                                            {{ $st }}
                                        </span>
                                        <span class="text-slate-500 font-bold">{{ $count }} paket ({{ $pct }}%)</span>
                                    </div>
                                    <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full {{ $colorClass }} rounded-full transition-all duration-500" style="width: {{ $pct }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Tabel Monitoring Pengiriman (Halaman 9 PDF) --}}
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Monitoring pengiriman</h2>
                            <p class="text-xs text-slate-400">Pantau pergerakan resi dan kurir yang bertugas</p>
                        </div>

                        {{-- Search & Filter Mini --}}
                        <form method="GET" action="{{ route('admin.dashboard') }}" class="flex items-center gap-2">
                            <div class="relative">
                                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari resi, nama..." class="text-xs pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722] w-48 sm:w-56">
                                <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <select name="status" onchange="this.form.submit()" class="text-xs py-2 px-2.5 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-700">
                                <option value="">Semua Status</option>
                                <option value="DIBUAT" {{ request('status') === 'DIBUAT' ? 'selected' : '' }}>DIBUAT</option>
                                <option value="DIJEMPUT" {{ request('status') === 'DIJEMPUT' ? 'selected' : '' }}>DIJEMPUT</option>
                                <option value="TRANSIT" {{ request('status') === 'TRANSIT' ? 'selected' : '' }}>TRANSIT</option>
                                <option value="DIANTAR" {{ request('status') === 'DIANTAR' ? 'selected' : '' }}>DIANTAR</option>
                                <option value="DITERIMA" {{ request('status') === 'DITERIMA' ? 'selected' : '' }}>DITERIMA</option>
                            </select>
                        </form>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="py-3 px-4">Nomor Resi</th>
                                    <th class="py-3 px-4">Pengirim & Tujuan</th>
                                    <th class="py-3 px-4">Layanan</th>
                                    <th class="py-3 px-4">Status</th>
                                    <th class="py-3 px-4">Kurir</th>
                                    <th class="py-3 px-4 text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($shipments as $shipment)
                                    <tr class="hover:bg-slate-50/60 transition group">
                                        <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                            <a href="{{ route('tracking.index', ['resi' => $shipment->tracking_number]) }}" target="_blank" class="hover:text-[#F26722] hover:underline flex items-center gap-1.5">
                                                <span>{{ $shipment->tracking_number }}</span>
                                                <svg class="w-3.5 h-3.5 text-slate-400 group-hover:text-[#F26722]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                            </a>
                                            <div class="text-[11px] font-normal text-slate-400 mt-0.5">{{ $shipment->created_at->format('d/m/Y H:i') }}</div>
                                        </td>
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-800">{{ $shipment->sender_name }}</div>
                                            <div class="text-slate-500 text-[11px]">Ke: {{ $shipment->recipient_name }} ({{ $shipment->recipient_city }})</div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-bold text-slate-700">{{ $shipment->service_type }}</span>
                                            <div class="text-[11px] text-slate-400">{{ $shipment->chargeable_weight }} kg</div>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <x-status-badge :status="$shipment->status" />
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @if($shipment->courier)
                                                <div class="font-semibold text-slate-800">{{ $shipment->courier->name }}</div>
                                                <div class="text-[11px] text-slate-400">{{ $shipment->courier->service_area }}</div>
                                            @else
                                                <span class="inline-flex items-center gap-1 text-amber-600 font-semibold bg-amber-50 px-2 py-0.5 rounded text-[11px]">
                                                    Belum ditugaskan
                                                </span>
                                            @endif
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <button type="button" onclick="selectShipmentForUpdate('{{ $shipment->id }}', '{{ $shipment->tracking_number }}', '{{ $shipment->status }}', '{{ $shipment->getNextStatus() }}', '{{ $shipment->recipient_city }}')" class="px-2.5 py-1 text-xs font-bold text-[#F26722] hover:bg-[#FFF4ED] rounded-lg transition border border-orange-200">
                                                Kelola
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                            Tidak ada data pengiriman ditemukan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($shipments->hasPages())
                        <div class="p-4 border-t border-slate-100">
                            {{ $shipments->links() }}
                        </div>
                    @endif
                </div>

            </div>

            {{-- Right Column (Quick Actions & Panels) (Halaman 9 PDF) --}}
            <div class="space-y-6">

                {{-- Panel 1: Kelola Status Pengiriman (Halaman 9 PDF) --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#F26722] flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Kelola status pengiriman</h2>
                            <p class="text-[11px] text-slate-400">Pembaruan tahapan berurutan</p>
                        </div>
                    </div>

                    <form id="updateStatusForm" method="POST" action="" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Resi Pengiriman</label>
                            <select id="quickSelectShipment" onchange="onShipmentDropdownChange(this)" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                                <option value="">-- Pilih nomor resi --</option>
                                @foreach($shipments as $sh)
                                    @if($sh->status !== 'DITERIMA')
                                        <option value="{{ $sh->id }}" data-resi="{{ $sh->tracking_number }}" data-status="{{ $sh->status }}" data-next="{{ $sh->getNextStatus() }}" data-city="{{ $sh->recipient_city }}">
                                            {{ $sh->tracking_number }} ({{ $sh->status }})
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        {{-- Info Status Terpilih --}}
                        <div id="statusInfoBox" class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-1 hidden">
                            <div class="flex justify-between">
                                <span class="text-slate-500">Status Saat Ini:</span>
                                <span id="currentStatusLabel" class="font-bold text-slate-800">-</span>
                            </div>
                            <div class="flex justify-between items-center pt-1 border-t border-slate-200">
                                <span class="text-slate-500">Tahap Berikutnya:</span>
                                <span id="nextStatusLabel" class="font-extrabold text-[#F26722] bg-[#FFF4ED] px-2 py-0.5 rounded">-</span>
                            </div>
                        </div>

                        <input type="hidden" name="status" id="nextStatusInput" value="">

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Saat Ini <span class="text-rose-500">*</span></label>
                            <input type="text" name="location" id="statusLocationInput" required placeholder="Contoh: Hub Logistik Surabaya" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Catatan / Deskripsi Tambahan</label>
                            <textarea name="description" rows="2" placeholder="Catatan operasional (opsional)" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]"></textarea>
                        </div>

                        <button type="submit" id="submitStatusBtn" disabled class="w-full py-2.5 px-4 bg-[#F26722] text-white text-xs font-bold rounded-xl hover:bg-[#d95616] transition shadow-xs disabled:opacity-50 disabled:cursor-not-allowed">
                            Perbarui Status Pengiriman
                        </button>
                    </form>
                </div>

                {{-- Panel 2: Penugasan Kurir Cepat (Halaman 9 PDF) --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Penugasan kurir cepat</h2>
                            <p class="text-[11px] text-slate-400">Tugaskan armada ke resi yang menunggu</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.couriers.assign') }}" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Paket Belum Ada Kurir</label>
                            <select name="shipment_id" required class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                                <option value="">-- Pilih paket --</option>
                                @forelse($unassignedShipments as $un)
                                    <option value="{{ $un->id }}">
                                        {{ $un->tracking_number }} — {{ $un->recipient_city }} ({{ $un->status }})
                                    </option>
                                @empty
                                    <option disabled>Semua paket aktif sudah memiliki kurir</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Kurir Operasional</label>
                            <select name="courier_id" required class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                                <option value="">-- Pilih kurir aktif --</option>
                                @foreach($availableCouriers as $cr)
                                    <option value="{{ $cr->id }}">
                                        {{ $cr->name }} ({{ $cr->service_area }}) — {{ $cr->status }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" class="w-full py-2.5 px-4 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition shadow-xs">
                            Tugaskan Kurir Sekarang
                        </button>
                    </form>
                </div>

                {{-- Panel 3: Shortcut Operasional --}}
                <div class="p-5 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 text-white shadow-sm">
                    <div class="text-xs font-bold text-[#F26722] uppercase tracking-wider mb-1">SOP Operasional</div>
                    <h3 class="text-sm font-bold mb-2">Urutan Status Pengiriman</h3>
                    <p class="text-xs text-slate-300 leading-relaxed mb-3">
                        Sistem menjaga integritas data pengiriman. Pembaruan status harus mengikuti urutan berurutan:
                        <span class="font-bold text-white block mt-1">DIBUAT → DIJEMPUT → TRANSIT → DIANTAR → DITERIMA</span>
                    </p>
                    <a href="{{ route('admin.shipments.index') }}" class="text-xs font-bold text-[#F26722] hover:text-orange-400 inline-flex items-center gap-1">
                        Buka manajemen seluruh pengiriman →
                    </a>
                </div>

            </div>

        </div>

    </div>

    {{-- Script Interaktif untuk Update Status --}}
    <script>
        function selectShipmentForUpdate(id, resi, currentStatus, nextStatus, city) {
            const dropdown = document.getElementById('quickSelectShipment');
            dropdown.value = id;
            updateStatusBox(id, resi, currentStatus, nextStatus, city);
            // Scroll smoothly to panel
            document.getElementById('updateStatusForm').scrollIntoView({ behavior: 'smooth', block: 'center' });
        }

        function onShipmentDropdownChange(select) {
            const selectedOpt = select.options[select.selectedIndex];
            if (!select.value) {
                document.getElementById('statusInfoBox').classList.add('hidden');
                document.getElementById('submitStatusBtn').disabled = true;
                return;
            }

            const id = select.value;
            const resi = selectedOpt.getAttribute('data-resi');
            const currentStatus = selectedOpt.getAttribute('data-status');
            const nextStatus = selectedOpt.getAttribute('data-next');
            const city = selectedOpt.getAttribute('data-city');

            updateStatusBox(id, resi, currentStatus, nextStatus, city);
        }

        function updateStatusBox(id, resi, currentStatus, nextStatus, city) {
            const form = document.getElementById('updateStatusForm');
            const infoBox = document.getElementById('statusInfoBox');
            const curLabel = document.getElementById('currentStatusLabel');
            const nextLabel = document.getElementById('nextStatusLabel');
            const nextInput = document.getElementById('nextStatusInput');
            const locationInput = document.getElementById('statusLocationInput');
            const submitBtn = document.getElementById('submitStatusBtn');

            form.action = `/admin/shipments/${id}/status`;

            infoBox.classList.remove('hidden');
            curLabel.innerText = currentStatus;

            if (nextStatus) {
                nextLabel.innerText = nextStatus;
                nextInput.value = nextStatus;
                submitBtn.disabled = false;
                submitBtn.innerText = `Perbarui Status ke ${nextStatus}`;
            } else {
                nextLabel.innerText = 'Selesai (Tidak ada status lanjutan)';
                nextInput.value = '';
                submitBtn.disabled = true;
                submitBtn.innerText = 'Paket Sudah DITERIMA';
            }

            if (!locationInput.value) {
                locationInput.value = `Hub ${city || 'Surabaya'}`;
            }
        }
    </script>
</x-admin-layout>
