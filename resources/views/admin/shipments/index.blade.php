<x-admin-layout title="Manajemen Seluruh Pengiriman - KirimCepat Admin">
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

        {{-- Top Header (Halaman 10 PDF) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Semua pengiriman</h1>
                <p class="text-slate-500 text-sm mt-0.5">Kelola dan pantau seluruh resi aktif dan riwayat di Jawa Timur.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.reports.export', request()->query()) }}" class="inline-flex items-center gap-2 px-4 py-2 bg-white border border-slate-200 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50 transition shadow-xs">
                    <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                    Ekspor CSV
                </a>
                <a href="{{ route('customer.shipments.create') }}" target="_blank" class="inline-flex items-center gap-2 px-4 py-2 bg-[#F26722] rounded-xl text-xs font-bold text-white hover:bg-[#d95616] transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Pengiriman Baru
                </a>
            </div>
        </div>

        {{-- Metric Badges --}}
        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-500 font-medium">Total Resi</div>
                <div class="text-xl font-extrabold text-slate-900 mt-1">{{ number_format($totalShipments) }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-500 font-medium">Dalam Proses</div>
                <div class="text-xl font-extrabold text-[#F26722] mt-1">{{ number_format($activeShipments) }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-500 font-medium">Berhasil Terkirim</div>
                <div class="text-xl font-extrabold text-emerald-600 mt-1">{{ number_format($deliveredShipments) }}</div>
            </div>
            <div class="bg-white p-4 rounded-xl border border-slate-200 shadow-xs">
                <div class="text-xs text-slate-500 font-medium">Belum Ada Kurir</div>
                <div class="text-xl font-extrabold text-amber-600 mt-1">{{ number_format($unassignedCount) }}</div>
            </div>
        </div>

        {{-- Filter Box (Halaman 10 PDF) --}}
        <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
            <form method="GET" action="{{ route('admin.shipments.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3">
                    {{-- Pencarian --}}
                    <div class="lg:col-span-2">
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Cari Pengiriman</label>
                        <div class="relative">
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nomor resi, pengirim, kota..." class="w-full text-xs pl-8 pr-3 py-2 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                            <svg class="w-4 h-4 text-slate-400 absolute left-2.5 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                        </div>
                    </div>

                    {{-- Status --}}
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Status</label>
                        <select name="status" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-700">
                            <option value="">Semua Status</option>
                            <option value="DIBUAT" {{ request('status') === 'DIBUAT' ? 'selected' : '' }}>DIBUAT</option>
                            <option value="DIJEMPUT" {{ request('status') === 'DIJEMPUT' ? 'selected' : '' }}>DIJEMPUT</option>
                            <option value="TRANSIT" {{ request('status') === 'TRANSIT' ? 'selected' : '' }}>TRANSIT</option>
                            <option value="DIANTAR" {{ request('status') === 'DIANTAR' ? 'selected' : '' }}>DIANTAR</option>
                            <option value="DITERIMA" {{ request('status') === 'DITERIMA' ? 'selected' : '' }}>DITERIMA</option>
                        </select>
                    </div>

                    {{-- Layanan --}}
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Layanan</label>
                        <select name="service_type" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-700">
                            <option value="">Semua Layanan</option>
                            <option value="REGULER" {{ request('service_type') === 'REGULER' ? 'selected' : '' }}>REGULER</option>
                            <option value="EKSPRES" {{ request('service_type') === 'EKSPRES' ? 'selected' : '' }}>EKSPRES</option>
                            <option value="CARGO" {{ request('service_type') === 'CARGO' ? 'selected' : '' }}>CARGO</option>
                        </select>
                    </div>

                    {{-- Kurir --}}
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase tracking-wider mb-1">Kurir</label>
                        <select name="courier_id" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white text-slate-700">
                            <option value="">Semua Kurir</option>
                            <option value="unassigned" {{ request('courier_id') === 'unassigned' ? 'selected' : '' }}>-- Belum Ditugaskan --</option>
                            @foreach($couriers as $cr)
                                <option value="{{ $cr->id }}" {{ request('courier_id') == $cr->id ? 'selected' : '' }}>{{ $cr->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Action filter bar --}}
                <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs">
                    <div class="flex items-center gap-3">
                        <span class="text-slate-500 font-medium">Rentang tanggal:</span>
                        <input type="date" name="date_from" value="{{ request('date_from') }}" class="py-1 px-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700">
                        <span class="text-slate-400">s/d</span>
                        <input type="date" name="date_to" value="{{ request('date_to') }}" class="py-1 px-2.5 bg-slate-50 border border-slate-200 rounded-lg text-slate-700">
                    </div>
                    <div class="flex items-center gap-2">
                        @if(request()->hasAny(['search', 'status', 'service_type', 'courier_id', 'date_from', 'date_to']))
                            <a href="{{ route('admin.shipments.index') }}" class="text-slate-500 hover:text-rose-600 font-semibold px-3 py-1.5">Reset Filter</a>
                        @endif
                        <button type="submit" class="px-4 py-1.5 bg-[#131B1E] text-white font-bold rounded-xl hover:bg-slate-800 transition">
                            Terapkan Filter
                        </button>
                    </div>
                </div>
            </form>
        </div>

        {{-- Tabel Seluruh Pengiriman (Halaman 10 PDF) --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-xs">
                    <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                        <tr>
                            <th class="py-3.5 px-4">Nomor Resi</th>
                            <th class="py-3.5 px-4">Pengirim & Penerima</th>
                            <th class="py-3.5 px-4">Tanggal Order</th>
                            <th class="py-3.5 px-4">Layanan & Berat</th>
                            <th class="py-3.5 px-4">Biaya</th>
                            <th class="py-3.5 px-4">Status</th>
                            <th class="py-3.5 px-4">Kurir</th>
                            <th class="py-3.5 px-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($shipments as $shipment)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="py-3.5 px-4 font-mono font-bold text-slate-900 whitespace-nowrap">
                                    <a href="{{ route('tracking.index', ['resi' => $shipment->tracking_number]) }}" target="_blank" class="hover:text-[#F26722] hover:underline flex items-center gap-1.5">
                                        <span>{{ $shipment->tracking_number }}</span>
                                        <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"></path></svg>
                                    </a>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="font-bold text-slate-800">{{ $shipment->sender_name }} <span class="text-slate-400 font-normal">({{ $shipment->sender_city }})</span></div>
                                    <div class="text-slate-500 text-[11px] mt-0.5">Ke: <span class="font-semibold text-slate-700">{{ $shipment->recipient_name }}</span> ({{ $shipment->recipient_city }})</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap text-slate-600">
                                    <div>{{ $shipment->created_at->translatedFormat('d M Y') }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $shipment->created_at->format('H:i') }} WIB</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <span class="inline-flex px-2 py-0.5 rounded-md text-[11px] font-bold bg-slate-100 text-slate-700">
                                        {{ $shipment->service_type }}
                                    </span>
                                    <div class="text-[11px] text-slate-400 mt-0.5">{{ $shipment->chargeable_weight }} kg ({{ $shipment->actual_weight }} kg real)</div>
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap font-bold text-slate-800">
                                    Rp {{ number_format($shipment->shipping_cost, 0, ',', '.') }}
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    <x-status-badge :status="$shipment->status" />
                                </td>
                                <td class="py-3.5 px-4 whitespace-nowrap">
                                    @if($shipment->courier)
                                        <div class="font-bold text-slate-800">{{ $shipment->courier->name }}</div>
                                        <div class="text-[11px] text-slate-400">{{ $shipment->courier->service_area }}</div>
                                    @else
                                        <span class="inline-flex items-center gap-1 text-amber-600 font-semibold bg-amber-50 px-2 py-0.5 rounded text-[11px]">
                                            Belum ada kurir
                                        </span>
                                    @endif
                                </td>
                                <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-1.5">
                                        {{-- Tombol Update Status --}}
                                        @if($shipment->status !== 'DITERIMA')
                                            <button type="button" onclick="openStatusModal('{{ $shipment->id }}', '{{ $shipment->tracking_number }}', '{{ $shipment->status }}', '{{ $shipment->getNextStatus() }}', '{{ $shipment->recipient_city }}', '{{ $shipment->courier_id ? 1 : 0 }}')" class="px-2.5 py-1 text-xs font-bold text-white bg-[#F26722] hover:bg-[#d95616] rounded-lg transition shadow-2xs">
                                                Status →
                                            </button>
                                        @else
                                            <span class="text-xs font-bold text-emerald-600 px-2.5 py-1">Selesai</span>
                                        @endif

                                        {{-- Tombol Tugaskan Kurir --}}
                                        <button type="button" onclick="openCourierModal('{{ $shipment->id }}', '{{ $shipment->tracking_number }}', '{{ $shipment->courier_id }}')" class="px-2.5 py-1 text-xs font-semibold text-slate-700 bg-slate-100 hover:bg-slate-200 rounded-lg transition">
                                            Kurir
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="py-12 text-center text-slate-400 text-xs">
                                    Tidak ada data pengiriman yang cocok dengan kriteria filter.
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

    {{-- Modal Update Status Pengiriman --}}
    <div id="statusModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-in fade-in zoom-in-95 duration-150">
            <button type="button" onclick="closeStatusModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 font-bold text-xl">×</button>

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F26722] flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Perbarui Status Pengiriman</h3>
                    <p id="modalResiSubtitle" class="text-xs font-mono text-slate-500">Resi: -</p>
                </div>
            </div>

            <form id="modalStatusForm" method="POST" action="" class="space-y-4">
                @csrf
                <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs space-y-1.5">
                    <div class="flex justify-between">
                        <span class="text-slate-500">Status Saat Ini:</span>
                        <span id="modalCurrentStatus" class="font-bold text-slate-800">-</span>
                    </div>
                    <div class="flex justify-between items-center pt-1.5 border-t border-slate-200">
                        <span class="text-slate-500">Tahap Berikutnya:</span>
                        <span id="modalNextStatus" class="font-extrabold text-[#F26722] bg-[#FFF4ED] px-2 py-0.5 rounded">-</span>
                    </div>
                </div>

                <input type="hidden" name="status" id="modalNextStatusInput" value="">

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Lokasi Saat Ini <span class="text-rose-500">*</span></label>
                    <input type="text" name="location" id="modalLocationInput" required placeholder="Contoh: Hub Transit Sidoarjo" class="w-full text-xs py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Deskripsi / Catatan Riwayat</label>
                    <textarea name="description" id="modalDescriptionInput" rows="2" placeholder="Catatan opsional perjalanan paket" class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]"></textarea>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="button" onclick="closeStatusModal()" class="flex-1 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-200 transition">
                        Batal
                    </button>
                    <button type="submit" id="modalSubmitBtn" class="flex-1 py-2.5 bg-[#F26722] text-white text-xs font-bold rounded-xl hover:bg-[#d95616] transition shadow-xs">
                        Konfirmasi Pembaruan
                    </button>
                </div>
            </form>
        </div>
    </div>

    {{-- Modal Tugaskan Kurir --}}
    <div id="courierModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-in fade-in zoom-in-95 duration-150">
            <button type="button" onclick="closeCourierModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 font-bold text-xl">×</button>

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tugaskan Kurir Armada</h3>
                    <p id="courierResiSubtitle" class="text-xs font-mono text-slate-500">Resi: -</p>
                </div>
            </div>

            <form id="modalCourierForm" method="POST" action="" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Kurir Operasional</label>
                    <select name="courier_id" id="modalCourierSelect" required class="w-full text-xs py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                        <option value="">-- Pilih kurir --</option>
                        @foreach($couriers as $cr)
                            <option value="{{ $cr->id }}" {{ $cr->status === 'Tidak aktif' ? 'disabled' : '' }}>
                                {{ $cr->name }} ({{ $cr->service_area }}) — {{ $cr->status }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="button" onclick="closeCourierModal()" class="flex-1 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-200 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-2.5 bg-slate-900 text-white text-xs font-bold rounded-xl hover:bg-slate-800 transition shadow-xs">
                        Simpan Penugasan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openStatusModal(id, resi, currentStatus, nextStatus, city, hasCourier) {
            const form = document.getElementById('modalStatusForm');
            form.action = `/admin/shipments/${id}/status`;

            document.getElementById('modalResiSubtitle').innerText = `Resi: ${resi}`;
            document.getElementById('modalCurrentStatus').innerText = currentStatus;
            document.getElementById('modalNextStatus').innerText = nextStatus || 'Selesai';
            document.getElementById('modalNextStatusInput').value = nextStatus;
            document.getElementById('modalLocationInput').value = `Hub ${city || 'Surabaya'}`;

            const submitBtn = document.getElementById('modalSubmitBtn');

            if (nextStatus === 'DIANTAR' && hasCourier === '0') {
                submitBtn.innerText = 'Peringatan: Tugaskan Kurir Dulu';
                submitBtn.classList.add('bg-amber-600', 'hover:bg-amber-700');
            } else {
                submitBtn.innerText = `Ubah ke ${nextStatus}`;
                submitBtn.classList.remove('bg-amber-600', 'hover:bg-amber-700');
            }

            document.getElementById('statusModal').classList.remove('hidden');
        }

        function closeStatusModal() {
            document.getElementById('statusModal').classList.add('hidden');
        }

        function openCourierModal(id, resi, currentCourierId) {
            const form = document.getElementById('modalCourierForm');
            form.action = `/admin/shipments/${id}/assign-courier`;

            document.getElementById('courierResiSubtitle').innerText = `Resi: ${resi}`;
            if (currentCourierId) {
                document.getElementById('modalCourierSelect').value = currentCourierId;
            } else {
                document.getElementById('modalCourierSelect').value = '';
            }

            document.getElementById('courierModal').classList.remove('hidden');
        }

        function closeCourierModal() {
            document.getElementById('courierModal').classList.add('hidden');
        }
    </script>
</x-admin-layout>
