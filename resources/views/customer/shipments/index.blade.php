<x-app-layout title="Riwayat Pengiriman - KirimCepat">
    <div class="space-y-8">
        
        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm flex items-center justify-between shadow-xs">
                <div class="flex items-center gap-3">
                    <div class="w-8 h-8 rounded-xl bg-emerald-500 text-white flex items-center justify-center font-bold shrink-0">
                        ✓
                    </div>
                    <div>
                        <div class="font-extrabold text-emerald-900">Berhasil!</div>
                        <div class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</div>
                    </div>
                </div>
                <button type="button" onclick="this.parentElement.remove()" class="text-emerald-500 hover:text-emerald-700 font-bold text-lg px-2">×</button>
            </div>
        @endif

        {{-- Header Halaman & Tombol Buat Pengiriman --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs font-semibold text-slate-400 mb-1">Workspace / Pelanggan</div>
                <h1 class="text-2xl lg:text-3xl font-extrabold text-[#131B1E] tracking-tight">Riwayat pengiriman</h1>
                <p class="text-sm text-slate-500 mt-0.5">Semua kirimanmu tersimpan rapi. Cari resi dan pantau perkembangannya.</p>
            </div>
            <a href="{{ route('customer.shipments.create') }}" 
                class="px-5 py-3 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-xs shadow-sm hover:shadow-md transition self-start sm:self-auto inline-flex items-center gap-2">
                <span>+ Buat pengiriman</span>
            </a>
        </div>

        {{-- 3 Summary Metric Cards (Sesuai Halaman 7 PDF) --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Total pengiriman</div>
                    <div class="text-3xl font-black text-slate-900">{{ $totalShipments }}</div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Paket aktif</div>
                    <div class="text-3xl font-black text-[#F26722]">{{ $activeShipments }}</div>
                </div>
            </div>
            <div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-xs flex items-center justify-between">
                <div>
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Paket selesai</div>
                    <div class="text-3xl font-black text-emerald-600">{{ $completedShipments }}</div>
                </div>
            </div>
        </div>

        {{-- Container Riwayat Pengiriman & Filter --}}
        <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs space-y-6">
            
            {{-- Filter Tabs Status (Semua, Dibuat, Dijemput, Transit, Diantar, Diterima) --}}
            <div class="flex items-center gap-2 overflow-x-auto pb-2 border-b border-slate-100 text-xs font-bold">
                <a href="{{ route('customer.shipments.index') }}" 
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ empty($statusFilter) ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    Semua ({{ $statusCounts['all'] }})
                </a>
                <a href="{{ route('customer.shipments.index', ['status' => 'dibuat']) }}" 
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'dibuat' ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    Dibuat ({{ $statusCounts['dibuat'] }})
                </a>
                <a href="{{ route('customer.shipments.index', ['status' => 'dijemput']) }}" 
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'dijemput' ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    Dijemput ({{ $statusCounts['dijemput'] }})
                </a>
                <a href="{{ route('customer.shipments.index', ['status' => 'transit']) }}" 
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'transit' ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    Transit ({{ $statusCounts['transit'] }})
                </a>
                <a href="{{ route('customer.shipments.index', ['status' => 'diantar']) }}" 
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'diantar' ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    Diantar ({{ $statusCounts['diantar'] }})
                </a>
                <a href="{{ route('customer.shipments.index', ['status' => 'diterima']) }}" 
                    class="px-4 py-2 rounded-xl transition whitespace-nowrap {{ $statusFilter === 'diterima' ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-500 hover:text-slate-800 hover:bg-slate-50' }}">
                    Diterima ({{ $statusCounts['diterima'] }})
                </a>
            </div>

            {{-- Baris Filter Form (Search, Tanggal, Tujuan) --}}
            <form method="GET" action="{{ route('customer.shipments.index') }}" class="grid grid-cols-1 sm:grid-cols-12 gap-3 text-xs">
                @if($statusFilter)
                    <input type="hidden" name="status" value="{{ $statusFilter }}">
                @endif

                <div class="sm:col-span-6 relative">
                    <input type="text" name="search" value="{{ request('search') }}" 
                        placeholder="Cari nomor resi atau penerima…"
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                </div>

                <div class="sm:col-span-3">
                    <select name="destination" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                        <option value="">Semua tujuan ⌄</option>
                        @foreach($cities as $c)
                            <option value="{{ $c }}" {{ request('destination') === $c ? 'selected' : '' }}>{{ $c }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="sm:col-span-3 flex items-center gap-2">
                    <button type="submit" class="w-full py-2.5 px-4 rounded-xl bg-orange-50 hover:bg-orange-100 text-[#F26722] font-bold text-xs transition">
                        Terapkan filter
                    </button>
                    @if(request()->hasAny(['search', 'destination', 'date', 'status']))
                        <a href="{{ route('customer.shipments.index') }}" class="px-3 py-2.5 rounded-xl border border-slate-200 text-slate-500 hover:bg-slate-50 text-xs font-semibold text-center">
                            Reset
                        </a>
                    @endif
                </div>
            </form>

            {{-- Tabel Riwayat Pengiriman Lengkap --}}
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
                        @forelse ($shipments as $shipment)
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
                                        Lacak
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-12 text-center text-slate-400">
                                    Tidak ada data pengiriman yang cocok dengan filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination & Footer --}}
            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
                <div>
                    Menampilkan {{ $shipments->firstItem() ?? 0 }}–{{ $shipments->lastItem() ?? 0 }} dari {{ $shipments->total() }} pengiriman
                </div>
                <div>
                    {{ $shipments->links() }}
                </div>
            </div>

            <div class="text-[11px] text-slate-400 italic pt-2">
                Riwayat ini hanya menampilkan pengiriman dari akun {{ auth()->user()->name }}.
            </div>
        </div>

    </div>
</x-app-layout>
