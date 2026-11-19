<x-admin-layout title="Manajemen Kurir - KirimCepat Admin">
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

        {{-- Top Header (Halaman 12 PDF) --}}
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-extrabold text-slate-900 tracking-tight">Manajemen kurir</h1>
                <p class="text-slate-500 text-sm mt-0.5">Kelola armada kurir operasional dan penugasan paket di Jawa Timur.</p>
            </div>
            <div class="flex items-center gap-3">
                <button type="button" onclick="openAddCourierModal()" class="inline-flex items-center gap-2 px-4 py-2 bg-[#F26722] rounded-xl text-xs font-bold text-white hover:bg-[#d95616] transition shadow-xs">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    + Tambah Kurir Baru
                </button>
            </div>
        </div>

        {{-- 4 Metric Cards (Halaman 12 PDF) --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            {{-- Total Armada --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Total armada</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-slate-900">{{ number_format($totalCouriers) }}</span>
                    <span class="text-xs font-bold text-slate-500 bg-slate-100 px-2 py-0.5 rounded-md">Kurir</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Armada operasional terdaftar</div>
            </div>

            {{-- Kurir Tersedia --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Kurir tersedia</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-emerald-600">{{ number_format($availableCouriers) }}</span>
                    <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-md">Siap tugas</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Siap menerima penugasan baru</div>
            </div>

            {{-- Kurir di Jalan --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Kurir di jalan</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-blue-600">{{ number_format($onDeliveryCouriers) }}</span>
                    <span class="text-xs font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded-md">Aktif kirim</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Sedang melakukan pengantaran paket</div>
            </div>

            {{-- Menunggu Kurir --}}
            <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                <div class="text-slate-500 text-xs font-bold uppercase tracking-wider mb-2">Menunggu kurir</div>
                <div class="flex items-baseline gap-2">
                    <span class="text-3xl font-extrabold text-amber-600">{{ $unassignedPackages->count() }}</span>
                    <span class="text-xs font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md">Paket</span>
                </div>
                <div class="text-slate-400 text-xs mt-2">Belum mendapatkan kurir pengantar</div>
            </div>
        </div>

        {{-- Main 2-Column Grid (Halaman 12 PDF) --}}
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            {{-- Left Column: Tabel Armada Kurir (Col Span 2) --}}
            <div class="lg:col-span-2 space-y-6">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
                    <div class="p-5 border-b border-slate-100 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-bold text-slate-900">Daftar armada kurir</h2>
                            <p class="text-xs text-slate-400">Data operasional kurir pengantaran KirimCepat</p>
                        </div>
                        <span class="text-xs font-bold text-slate-600 bg-slate-100 px-3 py-1 rounded-xl">
                            {{ $couriers->count() }} Terdaftar
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs">
                            <thead class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-100">
                                <tr>
                                    <th class="py-3.5 px-4">Nama Kurir</th>
                                    <th class="py-3.5 px-4">Nomor Kontak</th>
                                    <th class="py-3.5 px-4">Area Layanan</th>
                                    <th class="py-3.5 px-4">Beban Aktif</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-right">Ubah Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100">
                                @forelse($couriers as $courier)
                                    <tr class="hover:bg-slate-50/70 transition">
                                        <td class="py-3.5 px-4">
                                            <div class="font-bold text-slate-900 text-sm flex items-center gap-2">
                                                <div class="w-7 h-7 rounded-full bg-slate-100 text-slate-700 flex items-center justify-center font-bold text-xs shrink-0">
                                                    {{ substr($courier->name, 0, 1) }}
                                                </div>
                                                <span>{{ $courier->name }}</span>
                                            </div>
                                        </td>
                                        <td class="py-3.5 px-4 font-mono text-slate-600 whitespace-nowrap">
                                            {{ $courier->phone }}
                                        </td>
                                        <td class="py-3.5 px-4 font-semibold text-slate-700 whitespace-nowrap">
                                            <span class="inline-flex items-center gap-1">
                                                <svg class="w-3.5 h-3.5 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                                {{ $courier->service_area }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            <span class="font-bold text-slate-800">{{ $courier->active_shipments_count }}</span>
                                            <span class="text-slate-400 text-[11px]">paket aktif</span>
                                        </td>
                                        <td class="py-3.5 px-4 whitespace-nowrap">
                                            @php
                                                $badgeClass = match($courier->status) {
                                                    'Tersedia' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                                    'Di jalan' => 'bg-blue-50 text-blue-700 border-blue-200',
                                                    default => 'bg-slate-100 text-slate-600 border-slate-200',
                                                };
                                            @endphp
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-bold border {{ $badgeClass }}">
                                                {{ $courier->status }}
                                            </span>
                                        </td>
                                        <td class="py-3.5 px-4 text-right whitespace-nowrap">
                                            <form method="POST" action="{{ route('admin.couriers.update-status', $courier) }}" class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <select name="status" onchange="this.form.submit()" class="text-xs py-1 px-2 bg-slate-50 border border-slate-200 rounded-lg text-slate-700 focus:outline-hidden focus:border-[#F26722]">
                                                    <option value="Tersedia" {{ $courier->status === 'Tersedia' ? 'selected' : '' }}>Tersedia</option>
                                                    <option value="Di jalan" {{ $courier->status === 'Di jalan' ? 'selected' : '' }}>Di jalan</option>
                                                    <option value="Tidak aktif" {{ $courier->status === 'Tidak aktif' ? 'selected' : '' }}>Tidak aktif</option>
                                                </select>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="py-8 text-center text-slate-400 text-xs">
                                            Belum ada kurir yang terdaftar.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Ketentuan Role Kurir (Penjelasan Sesuai Ketentuan User) --}}
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs text-slate-600 space-y-1">
                    <div class="font-bold text-slate-800 flex items-center gap-1.5">
                        <svg class="w-4 h-4 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Catatan Arsitektur Sistem:
                    </div>
                    <p>
                        Kurir dikelola secara operasional oleh Admin dan <strong>bukan merupakan akun login aplikasi</strong>. Kurir yang berstatus <em>Tidak aktif</em> dicegah dari menerima penugasan paket baru.
                    </p>
                </div>
            </div>

            {{-- Right Column: Form Penugasan & Daftar Paket Menunggu (Halaman 12 PDF) --}}
            <div class="space-y-6">

                {{-- Form Tugaskan Paket ke Kurir --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-xl bg-orange-50 text-[#F26722] flex items-center justify-center font-bold">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-bold text-slate-900">Tugaskan paket ke kurir</h2>
                            <p class="text-[11px] text-slate-400">Pilih resi dan kurir yang siap antar</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.couriers.assign') }}" class="space-y-3.5">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Resi Paket</label>
                            <select name="shipment_id" required class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                                <option value="">-- Pilih nomor resi --</option>
                                @forelse($unassignedPackages as $pkg)
                                    <option value="{{ $pkg->id }}">
                                        {{ $pkg->tracking_number }} — {{ $pkg->recipient_city }} ({{ $pkg->status }})
                                    </option>
                                @empty
                                    <option disabled>Tidak ada paket yang menunggu kurir</option>
                                @endforelse
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Kurir Penerima Penugasan</label>
                            <select name="courier_id" required class="w-full text-xs py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                                <option value="">-- Pilih kurir operasional --</option>
                                @foreach($couriers as $cr)
                                    @if($cr->status !== 'Tidak aktif')
                                        <option value="{{ $cr->id }}">
                                            {{ $cr->name }} ({{ $cr->service_area }}) — {{ $cr->status }}
                                        </option>
                                    @endif
                                @endforeach
                            </select>
                        </div>

                        <button type="submit" {{ $unassignedPackages->isEmpty() ? 'disabled' : '' }} class="w-full py-2.5 px-4 bg-[#F26722] text-white text-xs font-bold rounded-xl hover:bg-[#d95616] transition shadow-xs disabled:opacity-50 disabled:cursor-not-allowed">
                            Tugaskan Paket Sekarang
                        </button>
                    </form>
                </div>

                {{-- Daftar Paket Menunggu Kurir (Halaman 12 PDF) --}}
                <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-xs">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-sm font-bold text-slate-900">Paket Menunggu Kurir</h3>
                        <span class="text-xs font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded-md">
                            {{ $unassignedPackages->count() }} Paket
                        </span>
                    </div>

                    <div class="space-y-2.5 max-h-80 overflow-y-auto pr-1">
                        @forelse($unassignedPackages as $upkg)
                            <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-xs flex items-center justify-between gap-2">
                                <div>
                                    <div class="font-mono font-bold text-slate-900">{{ $upkg->tracking_number }}</div>
                                    <div class="text-[11px] text-slate-500 mt-0.5">
                                        Ke: <span class="font-semibold text-slate-700">{{ $upkg->recipient_city }}</span> ({{ $upkg->service_type }})
                                    </div>
                                </div>
                                <x-status-badge :status="$upkg->status" />
                            </div>
                        @empty
                            <div class="p-4 text-center text-slate-400 text-xs bg-slate-50 rounded-xl">
                                Seluruh paket aktif telah memiliki kurir yang ditugaskan.
                            </div>
                        @endforelse
                    </div>
                </div>

            </div>

        </div>

    </div>

    {{-- Modal Tambah Kurir Baru --}}
    <div id="addCourierModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs flex items-center justify-center p-4 hidden">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl relative animate-in fade-in zoom-in-95 duration-150">
            <button type="button" onclick="closeAddCourierModal()" class="absolute top-4 right-4 text-slate-400 hover:text-slate-600 font-bold text-xl">×</button>

            <div class="flex items-center gap-3 mb-4">
                <div class="w-10 h-10 rounded-xl bg-orange-50 text-[#F26722] flex items-center justify-center font-bold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path></svg>
                </div>
                <div>
                    <h3 class="text-base font-extrabold text-slate-900">Tambah Armada Kurir Baru</h3>
                    <p class="text-xs text-slate-400">Pendaftaran data operasional kurir pengantar</p>
                </div>
            </div>

            <form method="POST" action="{{ route('admin.couriers.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Kurir <span class="text-rose-500">*</span></label>
                    <input type="text" name="name" required placeholder="Contoh: Dimas Pratama" class="w-full text-xs py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Telepon / WhatsApp <span class="text-rose-500">*</span></label>
                    <input type="text" name="phone" required placeholder="08xxxxxxxxxx" class="w-full text-xs py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Area Layanan Utama <span class="text-rose-500">*</span></label>
                    <input type="text" name="service_area" required placeholder="Contoh: Surabaya Timur & Pusat" class="w-full text-xs py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Status Awal Kurir <span class="text-rose-500">*</span></label>
                    <select name="status" required class="w-full text-xs py-2.5 px-3 bg-slate-50 border border-slate-200 rounded-xl focus:bg-white focus:outline-hidden focus:border-[#F26722]">
                        <option value="Tersedia">Tersedia (Siap bertugas)</option>
                        <option value="Di jalan">Di jalan (Sedang beroperasi)</option>
                        <option value="Tidak aktif">Tidak aktif (Cuti / Libur)</option>
                    </select>
                </div>

                <div class="flex items-center gap-2 pt-2">
                    <button type="button" onclick="closeAddCourierModal()" class="flex-1 py-2.5 bg-slate-100 text-slate-700 text-xs font-bold rounded-xl hover:bg-slate-200 transition">
                        Batal
                    </button>
                    <button type="submit" class="flex-1 py-2.5 bg-[#F26722] text-white text-xs font-bold rounded-xl hover:bg-[#d95616] transition shadow-xs">
                        Simpan Kurir
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openAddCourierModal() {
            document.getElementById('addCourierModal').classList.remove('hidden');
        }

        function closeAddCourierModal() {
            document.getElementById('addCourierModal').classList.add('hidden');
        }
    </script>
</x-admin-layout>
