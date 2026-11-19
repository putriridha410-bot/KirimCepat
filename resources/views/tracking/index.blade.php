@php
    $layout = auth()->check() ? (auth()->user()->isAdmin() ? 'admin-layout' : 'app-layout') : 'guest-layout';
@endphp

<x-dynamic-component :component="$layout" title="Lacak Paket - KirimCepat">
    <div class="space-y-8 {{ !auth()->check() ? 'max-w-7xl mx-auto px-6 py-12' : '' }}">
        
        {{-- Header Halaman --}}
        <div>
            @if(auth()->check())
                <div class="text-xs font-semibold text-slate-400 mb-1">Workspace / Pelanggan</div>
            @endif
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#131B1E] tracking-tight">Lacak paket</h1>
            <p class="text-sm text-slate-500 mt-0.5">Ikuti perjalanan paketmu, dari penjemputan hingga diterima dengan aman.</p>
        </div>

        {{-- Form Pencarian Resi (Sesuai Halaman 8 PDF) --}}
        <div class="bg-white rounded-3xl p-6 lg:p-7 border border-slate-200/80 shadow-xs">
            <form action="{{ route('tracking.index') }}" method="GET" class="flex flex-col sm:flex-row items-end gap-4">
                <div class="flex-1 w-full">
                    <label for="resi" class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">
                        Nomor resi
                    </label>
                    <input type="text" id="resi" name="resi" value="{{ old('resi', $trackingNumber) }}" required autofocus
                        placeholder="Contoh: KC20261117000128"
                        class="w-full px-4 py-3 rounded-2xl border border-slate-200 text-sm font-mono focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                </div>
                <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2 shrink-0">
                    <span>Lacak paket</span>
                    <span>→</span>
                </button>
            </form>
        </div>

        {{-- Hasil Pelacakan Resi --}}
        @if ($searched && $shipment)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
                
                {{-- Sisi Kiri: Detail Status & Timeline Perjalanan (8 kolom) --}}
                <div class="lg:col-span-8 space-y-6">
                    <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs space-y-6">
                        
                        {{-- Header Resi & Rute --}}
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-slate-100 gap-4">
                            <div>
                                <div class="text-2xl font-black font-mono text-[#131B1E] tracking-tight">
                                    {{ $shipment->tracking_number }}
                                </div>
                                <div class="text-sm font-semibold text-slate-500 mt-1">
                                    {{ $shipment->sender_city }} <span class="text-[#F26722]">→</span> {{ $shipment->recipient_city }} · {{ $shipment->service_type }}
                                </div>
                            </div>
                            <div>
                                <x-status-badge :status="$shipment->status" class="px-3.5 py-1 text-sm font-bold" />
                            </div>
                        </div>

                        {{-- Kotak Pemberitahuan Status Terkini --}}
                        <div class="p-4 rounded-2xl bg-[#FFF8F5] border border-orange-100 space-y-1">
                            <div class="text-xs font-bold text-[#F26722]">
                                @if($shipment->status === 'DITERIMA')
                                    Paket telah sampai dan diterima dengan aman.
                                @elseif($shipment->status === 'DIANTAR')
                                    Paketmu sedang menuju alamat penerima.
                                @elseif($shipment->status === 'TRANSIT')
                                    Paket dalam perjalanan antar kota (transit di hub logistik).
                                @elseif($shipment->status === 'DIJEMPUT')
                                    Paket telah diambil oleh kurir penjemput.
                                @else
                                    Pesanan telah dibuat dan menunggu penjemputan oleh kurir.
                                @endif
                            </div>
                            <div class="text-xs text-slate-500">
                                Estimasi tiba: {{ $shipment->estimated_delivery ? $shipment->estimated_delivery->isoFormat('D MMMM Y [sebelum] 17.00') : 'Hari ini' }}
                            </div>
                        </div>

                        {{-- Vertical Timeline: Riwayat Perjalanan (Sesuai Halaman 8 PDF) --}}
                        <div>
                            <div class="text-xs font-extrabold text-[#131B1E] uppercase tracking-wider mb-6">
                                Riwayat perjalanan
                            </div>

                            <div class="relative pl-6 space-y-8 before:absolute before:left-2 before:top-2 before:bottom-2 before:w-0.5 before:bg-[#F26722]/30">
                                @forelse ($shipment->logs as $index => $log)
                                    @php
                                        $isLatest = $loop->last;
                                    @endphp
                                    <div class="relative group">
                                        {{-- Dot Indikator --}}
                                        <div class="absolute -left-[29px] top-1 w-4 h-4 rounded-full border-2 border-white {{ $isLatest ? 'bg-[#F26722] ring-4 ring-orange-100' : 'bg-[#F26722]' }}"></div>
                                        
                                        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                            <div class="text-sm font-bold text-slate-800">
                                                {{ $log->status }}
                                            </div>
                                            <div class="text-xs text-slate-400 font-medium">
                                                {{ $log->created_at->format('d M, H.i') }}
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-500 mt-1 leading-relaxed">
                                            {{ $log->description ?? 'Status diperbarui.' }}
                                            @if($log->location)
                                                <span class="text-slate-400">({{ $log->location }})</span>
                                            @endif
                                        </p>
                                    </div>
                                @empty
                                    <div class="text-xs text-slate-400">Belum ada riwayat tercatat.</div>
                                @endforelse

                                {{-- Jika belum diterima, tampilkan status menunggu diterima --}}
                                @if($shipment->status !== 'DITERIMA')
                                    <div class="relative text-slate-400">
                                        <div class="absolute -left-[29px] top-1 w-4 h-4 rounded-full border-2 border-white bg-slate-200"></div>
                                        <div class="flex flex-col sm:flex-row sm:items-baseline justify-between gap-1">
                                            <div class="text-sm font-bold text-slate-400">
                                                Diterima
                                            </div>
                                            <div class="text-xs text-slate-400 font-medium">
                                                Menunggu
                                            </div>
                                        </div>
                                        <p class="text-xs text-slate-400 mt-1">
                                            Paket akan dikonfirmasi setelah diterima oleh penerima.
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <div class="pt-4 border-t border-slate-100 text-[11px] text-slate-400">
                            Pembaruan terakhir: {{ $shipment->updated_at->format('d F Y, H.i') }} WIB
                        </div>
                    </div>
                </div>

                {{-- Sisi Kanan: Detail Pengiriman (4 kolom) (Sesuai Halaman 8 PDF) --}}
                <div class="lg:col-span-4 space-y-6">
                    <div class="bg-white rounded-3xl p-6 lg:p-7 border border-slate-200/80 shadow-xs space-y-6">
                        <h3 class="text-base font-extrabold text-[#131B1E] border-b border-slate-100 pb-3">
                            Detail pengiriman
                        </h3>

                        {{-- Pengirim --}}
                        <div class="space-y-1">
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">PENGIRIM</span>
                            <div class="text-sm font-bold text-slate-800">{{ $shipment->sender_name }}</div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                {{ $shipment->sender_address }}<br>
                                {{ $shipment->sender_city }}, Jawa Timur
                            </p>
                        </div>

                        {{-- Penerima --}}
                        <div class="space-y-1 pt-3 border-t border-slate-100">
                            <span class="text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">PENERIMA</span>
                            <div class="text-sm font-bold text-slate-800">{{ $shipment->recipient_name }}</div>
                            <p class="text-xs text-slate-500 leading-relaxed">
                                {{ $shipment->recipient_address }}<br>
                                {{ $shipment->recipient_city }}, Jawa Timur
                            </p>
                        </div>

                        {{-- Rincian Layanan & Ongkir --}}
                        <div class="space-y-2.5 pt-3 border-t border-slate-100 text-xs">
                            <div class="flex justify-between text-slate-600">
                                <span>Layanan</span>
                                <span class="font-bold text-slate-800">{{ $shipment->service_type }}</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Berat ditagihkan</span>
                                <span class="font-bold text-slate-800">{{ $shipment->chargeable_weight }} kg</span>
                            </div>
                            <div class="flex justify-between text-slate-600">
                                <span>Dimensi paket</span>
                                <span class="font-mono text-slate-800">{{ (int)$shipment->length }} × {{ (int)$shipment->width }} × {{ (int)$shipment->height }} cm</span>
                            </div>
                            <div class="flex justify-between text-slate-600 pt-2 border-t border-slate-100">
                                <span class="font-bold text-slate-700">Ongkir</span>
                                <span class="text-sm font-black text-[#F26722]">Rp{{ number_format($shipment->shipping_cost, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        {{-- Bantuan Box --}}
                        <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs space-y-1">
                            <div class="font-bold text-slate-800">Ada kendala dengan paket ini?</div>
                            <a href="https://wa.me/628123456789" target="_blank" class="font-bold text-[#F26722] hover:underline block pt-1">
                                Hubungi bantuan KirimCepat →
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        @elseif($searched)
            {{-- Hasil Tidak Ditemukan --}}
            <div class="bg-white rounded-3xl p-12 text-center border border-slate-200/80 shadow-xs max-w-lg mx-auto space-y-3">
                <div class="w-12 h-12 rounded-full bg-rose-50 text-rose-500 flex items-center justify-center mx-auto text-xl font-bold">
                    !
                </div>
                <div class="text-lg font-bold text-slate-800">Nomor resi tidak ditemukan</div>
                <p class="text-xs text-slate-500">
                    Pastikan nomor resi yang Anda masukkan sudah benar (contoh: <span class="font-mono font-bold">KC20261117000128</span>).
                </p>
                <div class="pt-2">
                    <a href="{{ route('tracking.index', ['resi' => 'KC20261117000128']) }}" class="text-xs font-bold text-[#F26722] hover:underline">
                        Coba lihat contoh resi percontohan →
                    </a>
                </div>
            </div>
        @else
            {{-- Belum Melakukan Pencarian --}}
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-xs text-center text-xs text-slate-400">
                Masukkan nomor resi KirimCepat pada kolom di atas untuk melihat detail pelacakan langsung.
            </div>
        @endif

    </div>
</x-dynamic-component>
