<x-app-layout title="Dashboard Pelanggan - KirimCepat">
    <div class="space-y-8">
        
        {{-- Flash Pesan Sukses / Peringatan --}}
        @if (session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center justify-between">
                <span>{{ session('success') }}</span>
                <span class="text-xs text-emerald-600 font-mono">OK</span>
            </div>
        @endif

        {{-- Greeting & Tanggal --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
            <div>
                <h1 class="text-2xl lg:text-3xl font-extrabold text-[#131B1E] tracking-tight">
                    Halo, {{ auth()->user()->name }}. Siap kirim hari ini?
                </h1>
                <p class="text-sm text-slate-500 mt-0.5">
                    Kelola pengirimanmu dengan mudah, dari penjemputan sampai tujuan.
                </p>
            </div>
            <div class="text-xs font-bold text-slate-400 bg-white px-3.5 py-2 rounded-xl border border-slate-200 shrink-0 self-start sm:self-auto">
                {{ now()->isoFormat('dddd, D MMMM Y') }}
            </div>
        </div>

        {{-- 3 Kartu Statistik Pelanggan (Sesuai Desain Halaman 5 PDF) --}}
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
            {{-- Paket Aktif --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Paket aktif</div>
                    <div class="text-3xl font-black text-[#F26722]">{{ $activeShipments }}</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Dalam proses pengiriman</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-orange-50 text-[#F26722] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </div>
            </div>

            {{-- Paket Selesai --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Paket selesai</div>
                    <div class="text-3xl font-black text-emerald-600">{{ $completedShipments }}</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Sudah diterima dengan aman</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                </div>
            </div>

            {{-- Total Pengiriman --}}
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total pengiriman</div>
                    <div class="text-3xl font-black text-slate-900">{{ $totalShipments }}</div>
                    <div class="text-xs text-slate-500 font-medium mt-1">Seluruh pengirimanmu</div>
                </div>
                <div class="w-12 h-12 rounded-2xl bg-slate-50 text-slate-700 flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
            </div>
        </div>

        {{-- Form Cepat Pengiriman Baru + Estimasi Ongkir Transparan (Sesuai Halaman 5 PDF) --}}
        <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs">
            <div class="mb-6">
                <h2 class="text-xl font-extrabold text-[#131B1E] tracking-tight">Buat pengiriman baru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Lengkapi detailnya, selanjutnya biar kami yang urus.</p>
            </div>

            <form action="{{ route('customer.shipments.store') }}" method="POST" id="quick-shipment-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                @csrf

                {{-- Sisi Kiri: Input Data Pengirim, Penerima, Paket --}}
                <div class="lg:col-span-8 space-y-6">
                    {{-- 01 Pengirim --}}
                    <div>
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-xs font-extrabold text-[#131B1E] uppercase tracking-wider">01 Pengirim</span>
                            <button type="button" onclick="fillUserData()" class="text-xs font-bold text-[#F26722] hover:underline">
                                Gunakan data akun
                            </button>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nama pengirim</label>
                                <input type="text" name="sender_name" id="sender_name" value="{{ old('sender_name', auth()->user()->name) }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor telepon</label>
                                <input type="tel" name="sender_phone" id="sender_phone" value="{{ old('sender_phone', auth()->user()->phone ?? '0812 3456 7890') }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Alamat penjemputan</label>
                                <input type="text" name="sender_address" id="sender_address" value="{{ old('sender_address', 'Jl. Raya Darmo No. 28, Surabaya') }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kota asal</label>
                                <select name="sender_city" id="sender_city" onchange="recalculateCost()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                    @foreach($cities as $c)
                                        <option value="{{ $c }}" {{ $c === 'Surabaya' ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    {{-- 02 Penerima --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-extrabold text-[#131B1E] uppercase tracking-wider mb-3">02 Penerima</div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-3">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nama penerima</label>
                                <input type="text" name="recipient_name" id="recipient_name" value="{{ old('recipient_name', 'Nadia Putri') }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor telepon</label>
                                <input type="tel" name="recipient_phone" id="recipient_phone" value="{{ old('recipient_phone', '0857 2345 6789') }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kota tujuan · Jawa Timur</label>
                                <select name="recipient_city" id="recipient_city" onchange="recalculateCost()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                    @foreach($cities as $c)
                                        <option value="{{ $c }}" {{ $c === 'Malang' ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="sm:col-span-2">
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Alamat lengkap penerima</label>
                                <input type="text" name="recipient_address" id="recipient_address" value="{{ old('recipient_address', 'Jl. Ijen No. 15, Klojen, 65111') }}" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                        </div>
                    </div>

                    {{-- 03 Detail Paket & Layanan --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-extrabold text-[#131B1E] uppercase tracking-wider mb-3">03 Detail paket</div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 mb-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Berat aktual (kg)</label>
                                <input type="number" step="0.1" name="actual_weight" id="actual_weight" value="1.4" oninput="recalculateCost()" required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Panjang (cm)</label>
                                <input type="number" step="1" name="length" id="length" value="30" oninput="recalculateCost()" required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Lebar (cm)</label>
                                <input type="number" step="1" name="width" id="width" value="20" oninput="recalculateCost()" required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Tinggi (cm)</label>
                                <input type="number" step="1" name="height" id="height" value="20" oninput="recalculateCost()" required
                                    class="w-full px-3 py-2 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Pilihan Layanan</label>
                                <select name="service_type" id="service_type" onchange="recalculateCost()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                    <option value="Next Day" selected>Next Day (1–2 hari)</option>
                                    <option value="Same Day">Same Day (6–8 jam)</option>
                                    <option value="Kargo">Kargo (2–4 hari)</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Jadwal Penjemputan</label>
                                <input type="text" name="pickup_schedule_display" readonly value="Hari ini, 13.00–16.00" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-600 text-sm font-medium">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Kartu Estimasi Ongkir Transparan (Persis Sesuai Mockup PDF) --}}
                <div class="lg:col-span-4">
                    <div class="bg-[#FFF8F5] rounded-3xl p-6 border border-orange-100 shadow-sm space-y-4">
                        <div>
                            <span class="text-[11px] font-extrabold text-[#F26722] uppercase tracking-wider">ESTIMASI ONGKIR</span>
                            <h3 class="text-lg font-extrabold text-[#131B1E] tracking-tight">Transparan sejak awal.</h3>
                        </div>

                        <div class="pb-3 border-b border-orange-100">
                            <div class="text-sm font-bold text-slate-800" id="preview-route">Surabaya → Malang</div>
                            <div class="text-xs text-slate-500" id="preview-service">Jawa Timur · Next Day · 1–2 hari</div>
                        </div>

                        <div class="space-y-2 text-xs">
                            <div class="flex justify-between text-slate-600">
                                <span>Berat aktual</span>
                                <span class="font-bold text-slate-800" id="lbl-actual-weight">1,4 kg</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Berat volumetrik</span>
                                <span class="font-bold text-slate-800" id="lbl-volumetric-weight">2 kg</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Berat ditagihkan</span>
                                <span class="font-bold text-[#F26722]" id="lbl-chargeable-weight">2 kg</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Tarif zona / kg</span>
                                <span class="font-bold text-slate-800" id="lbl-rate-per-kg">Rp8.000</span>
                            </div>
                        </div>

                        {{-- Kotak Rumus Transparan --}}
                        <div class="p-3 rounded-2xl bg-white border border-orange-100 text-[11px] text-slate-500 space-y-1">
                            <div id="lbl-formula" class="font-mono text-slate-700">30 × 20 × 20 / 6000 = 2 kg volumetrik</div>
                            <div class="text-slate-400">Pembulatan ke atas dari berat terbesar.</div>
                            <div id="lbl-calc-cost" class="font-bold text-slate-800">2 kg × Rp8.000 = Rp16.000</div>
                        </div>

                        <div>
                            <div class="text-[11px] text-slate-500 font-medium">Total estimasi</div>
                            <div class="text-2xl font-black text-[#F26722]" id="lbl-total-cost">Rp16.000</div>
                        </div>

                        <button type="submit" class="w-full py-3.5 px-4 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                            <span>Buat pengiriman</span>
                            <span>→</span>
                        </button>

                        <div class="text-[10px] text-slate-400 text-center">
                            Contoh tarif zona untuk pratinjau desain.
                        </div>
                    </div>
                </div>
            </form>
        </div>

        {{-- Widget "Pantau Paketmu" (Horizontal Stepper Bar Sesuai Halaman 5 PDF) --}}
        @if ($activeShipment)
            <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-slate-100 gap-2 mb-6">
                    <div>
                        <div class="text-xs font-extrabold text-[#F26722] uppercase tracking-wider mb-1">Pantau paketmu</div>
                        <div class="text-base font-bold text-[#131B1E]">
                            <span class="font-mono text-slate-500">{{ $activeShipment->tracking_number }}</span> · 
                            {{ $activeShipment->recipient_name }} · 
                            {{ $activeShipment->sender_city }} → {{ $activeShipment->recipient_city }}
                        </div>
                    </div>
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#F26722] border border-orange-200">
                        Estimasi tiba: {{ $activeShipment->estimated_delivery ? $activeShipment->estimated_delivery->format('d M') : 'Hari ini' }}
                    </span>
                </div>

                {{-- Horizontal Stepper (Dibuat - Dijemput - Transit - Diantar - Diterima) --}}
                @php
                    $steps = [
                        'DIBUAT' => 'Dibuat',
                        'DIJEMPUT' => 'Dijemput',
                        'TRANSIT' => 'Transit',
                        'DIANTAR' => 'Diantar',
                        'DITERIMA' => 'Diterima',
                    ];
                    $currentRank = \App\Models\Shipment::STATUS_SEQUENCE[$activeShipment->status] ?? 1;
                @endphp

                <div class="relative py-4 px-2 sm:px-6">
                    <div class="absolute left-6 right-6 top-8 h-1 bg-slate-100 -translate-y-1/2 z-0"></div>
                    <div class="absolute left-6 top-8 h-1 bg-[#F26722] -translate-y-1/2 z-0 transition-all duration-500"
                        style="width: {{ (($currentRank - 1) / 4) * 100 }}%;"></div>

                    <div class="relative z-10 grid grid-cols-5 text-center">
                        @foreach ($steps as $stCode => $stLabel)
                            @php
                                $rank = \App\Models\Shipment::STATUS_SEQUENCE[$stCode];
                                $isPassed = $rank <= $currentRank;
                                $isCurrent = $rank === $currentRank;
                                $log = $activeShipment->logs->where('status', $stCode)->first();
                            @endphp
                            <div class="flex flex-col items-center">
                                <div class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-bold transition {{ $isPassed ? 'bg-[#F26722] text-white shadow-sm ring-4 ring-orange-100' : 'bg-white border-2 border-slate-200 text-slate-400' }}">
                                    @if ($isPassed)
                                        ✓
                                    @else
                                        {{ $rank }}
                                    @endif
                                </div>
                                <span class="text-xs font-bold mt-2 {{ $isCurrent ? 'text-[#F26722]' : ($isPassed ? 'text-slate-800' : 'text-slate-400') }}">
                                    {{ $stLabel }}
                                </span>
                                <span class="text-[10px] text-slate-400 mt-0.5">
                                    {{ $log ? $log->created_at->format('d M, H.i') : ($isPassed ? '-' : 'Menunggu') }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif

        {{-- Tabel Riwayat Pengiriman Terbaru (Sesuai Halaman 5 PDF) --}}
        <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-5 border-b border-slate-100 gap-4 mb-4">
                <div>
                    <h2 class="text-lg font-extrabold text-[#131B1E] tracking-tight">Riwayat pengiriman</h2>
                    <p class="text-xs text-slate-400">Hanya pengiriman dari akunmu yang ditampilkan.</p>
                </div>
                <div class="flex items-center gap-3">
                    <a href="{{ route('customer.shipments.index') }}" class="text-xs font-bold text-[#F26722] hover:underline">
                        Lihat semua →
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead>
                        <tr class="text-slate-400 border-b border-slate-100 font-bold uppercase tracking-wider">
                            <th class="py-3 px-3">Nomor resi</th>
                            <th class="py-3 px-3">Tanggal</th>
                            <th class="py-3 px-3">Penerima</th>
                            <th class="py-3 px-3">Tujuan</th>
                            <th class="py-3 px-3">Status</th>
                            <th class="py-3 px-3">Ongkir</th>
                            <th class="py-3 px-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($recentShipments as $shipment)
                            <tr class="hover:bg-slate-50/70 transition font-medium">
                                <td class="py-3.5 px-3 font-mono font-bold text-slate-900">
                                    {{ $shipment->tracking_number }}
                                </td>
                                <td class="py-3.5 px-3 text-slate-500">
                                    {{ $shipment->created_at->format('d M Y') }}
                                </td>
                                <td class="py-3.5 px-3 font-semibold text-slate-900">
                                    {{ $shipment->recipient_name }}
                                </td>
                                <td class="py-3.5 px-3 text-slate-600">
                                    {{ $shipment->recipient_city }}
                                </td>
                                <td class="py-3.5 px-3">
                                    <x-status-badge :status="$shipment->status" />
                                </td>
                                <td class="py-3.5 px-3 font-bold text-slate-900">
                                    Rp{{ number_format($shipment->shipping_cost, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-3 text-right">
                                    <a href="{{ route('tracking.index', ['resi' => $shipment->tracking_number]) }}" class="text-xs font-bold text-[#F26722] hover:underline">
                                        Detail
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-8 text-center text-slate-400">
                                    Belum ada pengiriman. Silakan buat pengiriman pertamamu di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-between text-xs text-slate-400">
                <div>Menampilkan {{ $recentShipments->count() }} dari {{ $totalShipments }} pengiriman</div>
                <a href="{{ route('customer.shipments.index') }}" class="font-bold text-[#F26722] hover:underline">
                    Buka halaman riwayat lengkap →
                </a>
            </div>
        </div>

    </div>

    {{-- Script Kalkulator Realtime Estimasi Ongkir --}}
    <script>
        function fillUserData() {
            document.getElementById('sender_name').value = "{{ auth()->user()->name }}";
            document.getElementById('sender_phone').value = "{{ auth()->user()->phone ?? '081234567890' }}";
        }

        function recalculateCost() {
            const actual = parseFloat(document.getElementById('actual_weight').value) || 0.1;
            const length = parseFloat(document.getElementById('length').value) || 1;
            const width = parseFloat(document.getElementById('width').value) || 1;
            const height = parseFloat(document.getElementById('height').value) || 1;
            const origin = document.getElementById('sender_city').value;
            const destination = document.getElementById('recipient_city').value;
            const service = document.getElementById('service_type').value;

            // Hitung volumetrik: (P × L × T) / 6000
            const volumetric = Math.round(((length * width * height) / 6000) * 100) / 100;
            // Chargeable: ceil(max(actual, volumetric))
            const chargeable = Math.ceil(Math.max(actual, volumetric));

            // Tarif dasar
            let rate = 8000;
            if (service === 'Same Day') rate = 12000;
            if (service === 'Kargo') rate = 4500;

            const total = chargeable * rate;

            // Update label
            document.getElementById('preview-route').innerText = `${origin} → ${destination}`;
            document.getElementById('preview-service').innerText = `Jawa Timur · ${service}`;
            document.getElementById('lbl-actual-weight').innerText = `${actual} kg`;
            document.getElementById('lbl-volumetric-weight').innerText = `${volumetric} kg`;
            document.getElementById('lbl-chargeable-weight').innerText = `${chargeable} kg`;
            document.getElementById('lbl-rate-per-kg').innerText = `Rp${rate.toLocaleString('id-ID')}`;
            document.getElementById('lbl-formula').innerText = `${length} × ${width} × ${height} / 6000 = ${volumetric} kg volumetrik`;
            document.getElementById('lbl-calc-cost').innerText = `${chargeable} kg × Rp${rate.toLocaleString('id-ID')} = Rp${total.toLocaleString('id-ID')}`;
            document.getElementById('lbl-total-cost').innerText = `Rp${total.toLocaleString('id-ID')}`;
        }
    </script>
</x-app-layout>
