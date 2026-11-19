@php
    $cityList = !empty($cities) ? $cities : [
        'Surabaya', 'Malang', 'Sidoarjo', 'Gresik', 'Mojokerto',
        'Pasuruan', 'Probolinggo', 'Kediri', 'Blitar', 'Madiun',
        'Jember', 'Banyuwangi', 'Batu', 'Tuban', 'Lamongan',
        'Bojonegoro', 'Jombang', 'Tulungagung', 'Lumajang'
    ];
@endphp
<x-app-layout title="Buat Pengiriman - KirimCepat">
    <div class="space-y-8">
        
        {{-- Header Halaman --}}
        <div>
            <div class="text-xs font-semibold text-slate-400 mb-1">Workspace / Pelanggan</div>
            <h1 class="text-2xl lg:text-3xl font-extrabold text-[#131B1E] tracking-tight">Buat pengiriman</h1>
            <p class="text-sm text-slate-500 mt-0.5">Isi data pengiriman, cek estimasi ongkir, lalu buat resi dalam satu halaman.</p>
        </div>

        {{-- 3-Step Flow Stepper (Sesuai Halaman 6 PDF) --}}
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 p-4 bg-[#FFF8F5] rounded-2xl border border-orange-100 text-xs font-bold text-slate-700">
            <div class="flex items-center gap-2 text-[#F26722]">
                <span class="w-6 h-6 rounded-full bg-[#F26722] text-white flex items-center justify-center text-[11px]">01</span>
                <span>Data pengiriman</span>
                <span class="hidden sm:inline text-orange-300 ml-auto">→</span>
            </div>
            <div class="flex items-center gap-2 text-slate-600">
                <span class="w-6 h-6 rounded-full bg-white text-slate-600 border border-slate-200 flex items-center justify-center text-[11px]">02</span>
                <span>Cek estimasi ongkir</span>
                <span class="hidden sm:inline text-slate-300 ml-auto">→</span>
            </div>
            <div class="flex items-center gap-2 text-slate-500">
                <span class="w-6 h-6 rounded-full bg-white text-slate-500 border border-slate-200 flex items-center justify-center text-[11px]">03</span>
                <span>Buat resi & tunggu kurir</span>
            </div>
        </div>

        {{-- Form Pembuatan Pengiriman --}}
        <form action="{{ route('customer.shipments.store') }}" method="POST" id="create-shipment-form" class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">
            @csrf

            {{-- Kolom Kiri: Form Detail (8 kolom) --}}
            <div class="lg:col-span-8 space-y-6">
                
                <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs space-y-6">
                    <div class="border-b border-slate-100 pb-4">
                        <h2 class="text-lg font-extrabold text-[#131B1E] tracking-tight">Buat pengiriman baru</h2>
                        <p class="text-xs text-slate-400 mt-0.5">Lengkapi detailnya, selanjutnya biar kami yang urus.</p>
                    </div>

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
                                    @foreach($cityList as $c)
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
                                    @foreach($cityList as $c)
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

                    {{-- 03 Detail Paket --}}
                    <div class="pt-4 border-t border-slate-100">
                        <div class="text-xs font-extrabold text-[#131B1E] uppercase tracking-wider mb-3">03 Detail paket</div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-3">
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
                    </div>
                </div>

                {{-- Penjemputan & Layanan Box Bawah --}}
                <div class="bg-white rounded-3xl p-6 lg:p-8 border border-slate-200/80 shadow-xs space-y-4">
                    <h3 class="text-base font-extrabold text-[#131B1E]">Penjemputan & layanan</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Layanan pengiriman</label>
                            <select name="service_type" id="service_type" onchange="recalculateCost()" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                <option value="Next Day" selected>Next Day · Estimasi 1–2 hari</option>
                                <option value="Same Day">Same Day · Estimasi 6–8 jam</option>
                                <option value="Kargo">Kargo · Estimasi 2–4 hari</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Jadwal penjemputan</label>
                            <input type="text" name="pickup_schedule_display" readonly value="Hari ini, 13.00–16.00" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-700 text-sm font-medium">
                        </div>
                    </div>
                    <p class="text-xs text-slate-400">
                        Pastikan paket sudah dikemas dan nomor pengirim dapat dihubungi.
                    </p>
                </div>
            </div>

            {{-- Kolom Kanan: Estimasi Ongkir Transparan & Resi Card (4 kolom) --}}
            <div class="lg:col-span-4 space-y-6">
                {{-- Box Estimasi Ongkir --}}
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

                {{-- Dark Box Info Format Resi (Sesuai Halaman 6 PDF) --}}
                <div class="bg-[#131B1E] text-white rounded-3xl p-6 shadow-md space-y-3">
                    <div class="text-base font-bold text-white">Satu resi untuk setiap kiriman.</div>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Nomor resi dibuat setelah pesanan dikirim.<br>
                        Format: <span class="font-mono font-bold text-[#F26722]">KC + tanggal + 6 digit unik</span>.
                    </p>
                    <p class="text-xs text-slate-400">
                        Pantau progresnya di menu Lacak paket.
                    </p>
                    <div class="pt-2 border-t border-slate-800 text-xs font-mono text-slate-400">
                        Contoh: <span class="text-white font-semibold">KC20261118000133</span>
                    </div>
                </div>
            </div>
        </form>

    </div>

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

            const volumetric = Math.round(((length * width * height) / 6000) * 100) / 100;
            const chargeable = Math.ceil(Math.max(actual, volumetric));

            let rate = 8000;
            if (service === 'Same Day') rate = 12000;
            if (service === 'Kargo') rate = 4500;

            const total = chargeable * rate;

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
