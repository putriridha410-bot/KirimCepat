<x-guest-layout title="KirimCepat - Ekspedisi Andalan Jawa Timur">
    {{-- Sticky Top Navigation Bar --}}
    <header class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#E5E7EB]">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            {{-- Logo Resmi KirimCepat (Ikon KC + Wordmark KirimCepat Oranye Sesuai Gambar) --}}
            <x-logo href="{{ route('home') }}" size="md" />

            {{-- Navigasi Menu Tengah --}}
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-[#4B5563]">
                <a href="#beranda" class="text-[#111827] font-semibold hover:text-[#F26722] transition-colors">Beranda</a>
                <a href="#layanan" class="hover:text-[#111827] transition-colors">Layanan</a>
                <a href="#cara-kerja" class="hover:text-[#111827] transition-colors">Cara Kerja</a>
                <a href="#bisnis" class="hover:text-[#111827] transition-colors">Untuk Bisnis</a>
                <a href="#bantuan" class="hover:text-[#111827] transition-colors">Bantuan</a>
            </nav>

            {{-- Tombol Masuk dan CTA Oranye "Buat akun ->" di Kanan Sesuai Gambar --}}
            <div class="flex items-center gap-4">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-[#111827] hover:bg-slate-800 text-white text-xs sm:text-sm font-semibold shadow-xs transition duration-150">
                            <span>Dashboard Admin</span>
                            <span class="text-xs">→</span>
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-[#F26722] hover:bg-[#DC530F] text-white text-xs sm:text-sm font-semibold shadow-xs transition duration-150">
                            <span>Dashboard Saya</span>
                            <span class="text-xs">→</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="text-sm font-semibold text-[#374151] hover:text-[#111827] px-2 py-1.5 transition-colors">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-1.5 px-5 py-2.5 rounded-lg bg-[#F26722] hover:bg-[#DC530F] text-white text-xs sm:text-sm font-semibold shadow-xs transition duration-150">
                        <span>Buat akun</span>
                        <span class="text-xs">→</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1">
        {{-- (1) Hero Dua Kolom Sesuai Gambar --}}
        <section id="beranda" class="pt-12 pb-16 lg:pt-16 lg:pb-24 bg-white">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-8 items-center">

                {{-- Kolom Kiri Hero --}}
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-medium text-[#4B5563] bg-[#F8F9FA] border border-[#E5E7EB] mb-6">
                        Ekspedisi andalan Jawa Timur
                    </div>

                    <h1 class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-[#111827] tracking-tight leading-[1.14] mb-6">
                        Kirim paket jadi<br>
                        lebih cepat &amp; <span class="text-[#F26722]">tenang.</span>
                    </h1>

                    <p class="text-base sm:text-lg text-[#6B7280] leading-relaxed max-w-xl mb-8 font-normal">
                        Solusi pengiriman terpercaya ke seluruh Jawa Timur. Jemput di depan pintu, lacak secara real-time, sampai tujuan tepat waktu.
                    </p>

                    <div class="flex flex-wrap items-center gap-3.5">
                        <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#F26722] hover:bg-[#DC530F] text-white font-semibold text-sm shadow-xs transition duration-150">
                            <span>Kirim Sekarang</span>
                            <span class="text-sm">→</span>
                        </a>
                        <button type="button" onclick="focusTrackResi()"
                            class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-white hover:bg-[#F8F9FA] border border-[#E5E7EB] text-[#374151] font-semibold text-sm shadow-xs transition duration-150 cursor-pointer">
                            <span>Lacak Paket</span>
                            <span class="text-sm text-[#6B7280]">↗</span>
                        </button>
                    </div>
                </div>

                {{-- Kolom Kanan: Kartu Form Dua Tab (Cek Ongkir & Lacak Resi) --}}
                <div class="lg:col-span-5">
                    <div id="hero-widget-card" class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sm:p-7 shadow-[0_4px_24px_rgba(0,0,0,0.04)]">

                        {{-- Segmented Tabs Sesuai Gambar --}}
                        <div class="grid grid-cols-2 p-1 bg-[#F3F4F6] rounded-xl mb-6">
                            <button type="button" id="tab-cek-ongkir" onclick="switchWidgetTab('ongkir')"
                                class="py-2 text-center text-xs font-semibold rounded-lg transition-all duration-150 bg-white text-[#111827] shadow-xs cursor-pointer">
                                Cek Ongkir
                            </button>
                            <button type="button" id="tab-lacak-resi" onclick="switchWidgetTab('lacak')"
                                class="py-2 text-center text-xs font-medium rounded-lg transition-all duration-150 text-[#6B7280] hover:text-[#111827] cursor-pointer">
                                Lacak Resi
                            </button>
                        </div>

                        {{-- Tab 1: Cek Ongkir (Aktif) --}}
                        <div id="content-cek-ongkir" class="space-y-4">
                            <h3 class="text-base font-bold text-[#111827]">
                                Pengirimanmu mulai di sini.
                            </h3>

                            <form id="form-cek-ongkir" onsubmit="handleCekOngkir(event)" class="space-y-4">
                                <div>
                                    <label for="origin_city" class="block text-xs font-medium text-[#4B5563] mb-1.5">Kota asal</label>
                                    <div class="relative">
                                        <select id="origin_city" name="origin" class="w-full appearance-none px-3.5 py-2.5 pr-10 rounded-lg border border-[#E5E7EB] text-sm text-[#111827] bg-white focus:border-[#F26722] focus:ring-1 focus:ring-[#F26722] outline-none transition cursor-pointer">
                                            @foreach($cities as $c)
                                                <option value="{{ $c }}" {{ $c === 'Surabaya' ? 'selected' : '' }}>{{ $c }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-[#9CA3AF]">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="destination_city" class="block text-xs font-medium text-[#4B5563] mb-1.5">Kota tujuan</label>
                                    <div class="relative">
                                        <select id="destination_city" name="destination" class="w-full appearance-none px-3.5 py-2.5 pr-10 rounded-lg border border-[#E5E7EB] text-sm text-[#111827] bg-white focus:border-[#F26722] focus:ring-1 focus:ring-[#F26722] outline-none transition cursor-pointer">
                                            @foreach($cities as $c)
                                                <option value="{{ $c }}" {{ $c === 'Malang' ? 'selected' : '' }}>{{ $c }}</option>
                                            @endforeach
                                        </select>
                                        <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center px-3 text-[#9CA3AF]">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                                        </div>
                                    </div>
                                </div>

                                <div>
                                    <label for="weight" class="block text-xs font-medium text-[#4B5563] mb-1.5">Berat paket</label>
                                    <div class="grid grid-cols-12 gap-3 items-center">
                                        <div class="col-span-5 relative">
                                            <input type="number" id="weight" name="weight" value="1" min="0.1" step="0.1" required
                                                class="w-full px-3.5 py-2.5 pr-9 rounded-lg border border-[#E5E7EB] text-sm text-[#111827] bg-white focus:border-[#F26722] focus:ring-1 focus:ring-[#F26722] outline-none transition">
                                            <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-[#9CA3AF]">kg</span>
                                        </div>
                                        <div class="col-span-7">
                                            <button type="submit" id="btn-submit-ongkir"
                                                class="w-full py-2.5 px-4 rounded-lg bg-[#F26722] hover:bg-[#DC530F] text-white font-semibold text-sm shadow-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                                <span>Cek Tarif</span>
                                                <span class="text-xs">→</span>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </form>

                            {{-- Hasil Kalkulasi Tarif Cepat --}}
                            <div id="hasil-ongkir" class="hidden mt-4 pt-4 border-t border-[#E5E7EB] space-y-2.5">
                                <div class="text-[11px] font-bold text-[#6B7280] uppercase tracking-wider">Hasil Estimasi Tarif</div>
                                <div id="rates-list" class="space-y-2">
                                    {{-- Hasil terisi via AJAX --}}
                                </div>
                            </div>

                            <p class="text-[11px] text-[#9CA3AF] text-center pt-2">
                                Layanan pengiriman ke seluruh Jawa Timur.
                            </p>
                        </div>

                        {{-- Tab 2: Lacak Resi --}}
                        <div id="content-lacak-resi" class="hidden space-y-4">
                            <h3 class="text-base font-bold text-[#111827]">
                                Lacak posisi paketmu.
                            </h3>
                            <p class="text-xs text-[#6B7280] leading-relaxed">
                                Masukkan nomor resi KirimCepat untuk memantau status secara langsung.
                            </p>

                            <form action="{{ route('tracking.index') }}" method="GET" class="space-y-4">
                                <div>
                                    <label for="resi_input" class="block text-xs font-medium text-[#4B5563] mb-1.5">Nomor resi</label>
                                    <input type="text" id="resi_input" name="resi" placeholder="Contoh: KC20261117000128" required
                                        class="w-full px-3.5 py-2.5 rounded-lg border border-[#E5E7EB] text-sm text-[#111827] bg-white font-mono placeholder:font-sans placeholder:text-[#9CA3AF] focus:border-[#F26722] focus:ring-1 focus:ring-[#F26722] outline-none transition">
                                </div>

                                <button type="submit"
                                    class="w-full py-2.5 px-4 rounded-lg bg-[#F26722] hover:bg-[#DC530F] text-white font-semibold text-sm shadow-xs transition flex items-center justify-center gap-1.5 cursor-pointer">
                                    <span>Lacak Sekarang</span>
                                    <span class="text-xs">→</span>
                                </button>
                            </form>

                            <p class="text-[11px] text-[#9CA3AF] text-center pt-2">
                                Data pelacakan diperbarui otomatis setiap kurir bergerak.
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </section>

        {{-- (2) Baris Metrik 3 Kolom Berpemisah Tipis --}}
        <section class="border-y border-[#E5E7EB] bg-white py-8 lg:py-10">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-[#E5E7EB]">
                <div class="flex items-center justify-center sm:justify-start gap-4 py-3 sm:py-0 sm:pr-8">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#111827] tracking-tight">20K+</span>
                    <span class="text-xs text-[#6B7280] font-medium leading-tight">Paket terkirim</span>
                </div>
                <div class="flex items-center justify-center sm:justify-start gap-4 py-4 sm:py-0 sm:px-8">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#111827] tracking-tight">98%</span>
                    <span class="text-xs text-[#6B7280] font-medium leading-tight">Tepat waktu</span>
                </div>
                <div class="flex items-center justify-center sm:justify-start gap-4 py-3 sm:py-0 sm:pl-8">
                    <span class="text-3xl sm:text-4xl font-extrabold text-[#111827] tracking-tight">35+</span>
                    <span class="text-xs text-[#6B7280] font-medium leading-tight">Kota terjangkau</span>
                </div>
            </div>
        </section>

        {{-- (3) Grid Layanan 3 Kolom (Same Day, Next Day, Kargo) --}}
        <section id="layanan" class="py-20 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-6">

                {{-- Header Layanan --}}
                <div class="flex flex-col md:flex-row md:items-end justify-between mb-8 gap-4">
                    <div>
                        <span class="text-[11px] font-bold text-[#F26722] uppercase tracking-wider block mb-1">LAYANAN KAMI</span>
                        <h2 class="text-3xl lg:text-4xl font-extrabold text-[#111827] tracking-tight leading-tight">
                            Pengiriman mudah,<br>untuk setiap kebutuhan.
                        </h2>
                    </div>
                    <p class="text-xs sm:text-sm text-[#6B7280] max-w-sm leading-relaxed">
                        Dari paket pribadi sampai kebutuhan bisnis, kami memastikan setiap kiriman tiba dengan aman dan tepat waktu.
                    </p>
                </div>

                {{-- Garis Pemisah Tipis --}}
                <div class="border-t border-[#E5E7EB] mb-10"></div>

                {{-- 3 Kolom Layanan Sesuai Gambar --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">

                    {{-- Same Day --}}
                    <div class="flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 mb-2">
                                <h3 class="text-xl font-bold text-[#111827]">Same Day</h3>
                                <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-[#FFF7ED] text-[#F26722] border border-[#FFEDD5]">
                                    PALING POPULER
                                </span>
                            </div>
                            <p class="text-xs text-[#6B7280] leading-relaxed mb-4 min-h-9">
                                Paket tiba di hari yang sama untuk pengiriman dalam kota.
                            </p>
                            <div class="text-xs text-[#9CA3AF] mb-6">
                                6–8 jam
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] text-[#9CA3AF] mb-0.5">Mulai dari</div>
                            <div class="text-2xl font-extrabold text-[#111827] mb-2 tracking-tight">Rp12.000</div>
                            <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#F26722] hover:text-[#DC530F] transition-colors">
                                <span>Pilih layanan</span>
                                <span>↗</span>
                            </a>
                        </div>
                    </div>

                    {{-- Next Day --}}
                    <div class="flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 mb-2">
                                <h3 class="text-xl font-bold text-[#111827]">Next Day</h3>
                            </div>
                            <p class="text-xs text-[#6B7280] leading-relaxed mb-4 min-h-9">
                                Solusi ekonomis dengan estimasi tiba keesokan harinya.
                            </p>
                            <div class="text-xs text-[#9CA3AF] mb-6">
                                1–2 hari
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] text-[#9CA3AF] mb-0.5">Mulai dari</div>
                            <div class="text-2xl font-extrabold text-[#111827] mb-2 tracking-tight">Rp8.000</div>
                            <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#F26722] hover:text-[#DC530F] transition-colors">
                                <span>Pilih layanan</span>
                                <span>↗</span>
                            </a>
                        </div>
                    </div>

                    {{-- Kargo --}}
                    <div class="flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-2.5 mb-2">
                                <h3 class="text-xl font-bold text-[#111827]">Kargo</h3>
                            </div>
                            <p class="text-xs text-[#6B7280] leading-relaxed mb-4 min-h-9">
                                Pengiriman barang besar dan berat dengan harga lebih hemat.
                            </p>
                            <div class="text-xs text-[#9CA3AF] mb-6">
                                2–4 hari
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] text-[#9CA3AF] mb-0.5">Mulai dari</div>
                            <div class="text-2xl font-extrabold text-[#111827] mb-2 tracking-tight">Rp4.500/kg</div>
                            <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}"
                                class="inline-flex items-center gap-1 text-xs font-semibold text-[#F26722] hover:text-[#DC530F] transition-colors">
                                <span>Pilih layanan</span>
                                <span>↗</span>
                            </a>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        {{-- (4) Alur 4 Langkah Bernomor (01–04) --}}
        <section id="cara-kerja" class="py-20 lg:py-24 bg-[#F8F9FA] border-y border-[#E5E7EB]">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-start">

                {{-- Kiri: Judul & CTA --}}
                <div class="lg:col-span-5 space-y-4">
                    <span class="text-[11px] font-bold text-[#F26722] uppercase tracking-wider block">CARA KERJA</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-[#111827] tracking-tight leading-tight">
                        Kirim paket<br>tanpa ribet.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B7280] leading-relaxed max-w-sm">
                        Hanya empat langkah sederhana, selanjutnya biar kami yang urus.
                    </p>
                    <div class="pt-2">
                        <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}"
                            class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-semibold text-[#F26722] hover:text-[#DC530F] transition-colors">
                            <span>Kirim Sekarang</span>
                            <span>→</span>
                        </a>
                    </div>
                </div>

                {{-- Kanan: 4 Langkah Bernomor Sesuai Gambar --}}
                <div class="lg:col-span-7 divide-y divide-[#E5E7EB]">

                    {{-- 01 --}}
                    <div class="flex items-start gap-6 py-6 first:pt-0 last:pb-0">
                        <span class="text-xl font-extrabold text-[#F26722] tracking-tight shrink-0 w-8">01</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#111827] mb-1">Isi data pengiriman</h4>
                            <p class="text-xs text-[#6B7280] leading-relaxed">Masukkan detail pengirim, penerima, dan paket.</p>
                        </div>
                    </div>

                    {{-- 02 --}}
                    <div class="flex items-start gap-6 py-6 last:pb-0">
                        <span class="text-xl font-extrabold text-[#F26722] tracking-tight shrink-0 w-8">02</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#111827] mb-1">Pilih layanan</h4>
                            <p class="text-xs text-[#6B7280] leading-relaxed">Sesuaikan kecepatan dan biaya dengan kebutuhanmu.</p>
                        </div>
                    </div>

                    {{-- 03 --}}
                    <div class="flex items-start gap-6 py-6 last:pb-0">
                        <span class="text-xl font-extrabold text-[#F26722] tracking-tight shrink-0 w-8">03</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#111827] mb-1">Kurir menjemput</h4>
                            <p class="text-xs text-[#6B7280] leading-relaxed">Kurir kami datang mengambil paket di lokasimu.</p>
                        </div>
                    </div>

                    {{-- 04 --}}
                    <div class="flex items-start gap-6 py-6 last:pb-0">
                        <span class="text-xl font-extrabold text-[#F26722] tracking-tight shrink-0 w-8">04</span>
                        <div>
                            <h4 class="text-sm font-bold text-[#111827] mb-1">Paket sampai</h4>
                            <p class="text-xs text-[#6B7280] leading-relaxed">Pantau perjalanan paket hingga tiba dengan aman.</p>
                        </div>
                    </div>

                </div>

            </div>
        </section>

        {{-- (5) Bagian Bisnis dengan Preview Kartu Dashboard Ringkas --}}
        <section id="bisnis" class="py-20 lg:py-24 bg-white">
            <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16 items-center">

                {{-- Kiri: Poin Keunggulan --}}
                <div class="lg:col-span-6 space-y-6">
                    <span class="text-[11px] font-bold text-[#F26722] uppercase tracking-wider block">KIRIMCEPAT BUSINESS</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-[#111827] tracking-tight leading-tight">
                        Partner logistik yang<br>tumbuh bersama bisnismu.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B7280] leading-relaxed max-w-lg">
                        Kelola ratusan pengiriman dalam satu dashboard. Lebih efisien, transparan, dan mudah dipantau.
                    </p>

                    <div class="space-y-3 pt-1">
                        <div class="flex items-center gap-3 text-xs sm:text-sm font-medium text-[#374151]">
                            <svg class="w-4 h-4 text-[#F26722] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span>Dashboard pengiriman terpusat</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs sm:text-sm font-medium text-[#374151]">
                            <svg class="w-4 h-4 text-[#F26722] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span>Rekap &amp; laporan otomatis</span>
                        </div>
                        <div class="flex items-center gap-3 text-xs sm:text-sm font-medium text-[#374151]">
                            <svg class="w-4 h-4 text-[#F26722] shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"></path></svg>
                            <span>Dukungan prioritas</span>
                        </div>
                    </div>

                    <div class="pt-3">
                        <a href="{{ route('login') }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-lg border border-[#E5E7EB] bg-white hover:bg-[#F8F9FA] text-[#111827] text-xs sm:text-sm font-semibold shadow-xs transition duration-150">
                            <span>Pelajari untuk Bisnis</span>
                            <span class="text-xs">→</span>
                        </a>
                    </div>
                </div>

                {{-- Kanan: Preview Kartu Dashboard Ringkas (Halo, Bisnis Maju) Sesuai Gambar --}}
                <div class="lg:col-span-6">
                    <div class="bg-white rounded-2xl border border-[#E5E7EB] p-6 sm:p-7 shadow-[0_4px_24px_rgba(0,0,0,0.03)]">

                        <div class="mb-5">
                            <span class="text-[10px] text-[#9CA3AF] uppercase tracking-wider block mb-0.5">Ringkasan hari ini</span>
                            <div class="text-base font-bold text-[#111827]">Halo, Bisnis Maju</div>
                        </div>

                        {{-- 3 Kotak Metrik Ringkasan Angka --}}
                        <div class="grid grid-cols-3 gap-3 mb-6">
                            <div class="p-3.5 rounded-xl bg-[#F8F9FA] border border-[#E5E7EB]/80">
                                <div class="text-[10px] text-[#9CA3AF] mb-1">Total Kiriman</div>
                                <div class="text-lg font-bold text-[#111827] tracking-tight">1.248</div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#F8F9FA] border border-[#E5E7EB]/80">
                                <div class="text-[10px] text-[#9CA3AF] mb-1">Dalam Proses</div>
                                <div class="text-lg font-bold text-[#111827] tracking-tight">186</div>
                            </div>
                            <div class="p-3.5 rounded-xl bg-[#F8F9FA] border border-[#E5E7EB]/80">
                                <div class="text-[10px] text-[#9CA3AF] mb-1">Sukses</div>
                                <div class="text-lg font-bold text-[#111827] tracking-tight">1.062</div>
                            </div>
                        </div>

                        {{-- Daftar Status Resi Terbaru --}}
                        <div class="text-xs font-semibold text-[#4B5563] mb-2.5">Pengiriman terbaru</div>
                        <div class="space-y-2 text-xs">
                            <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F8F9FA] border border-[#E5E7EB]/60">
                                <span class="text-[#374151] font-mono font-medium text-[11px]">KC240830113455</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#FFF7ED] text-[#F26722] border border-[#FFEDD5]">
                                    Diproses
                                </span>
                            </div>
                            <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F8F9FA] border border-[#E5E7EB]/60">
                                <span class="text-[#374151] font-mono font-medium text-[11px]">KC240830118900</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#FFF7ED] text-[#F26722] border border-[#FFEDD5]">
                                    Diproses
                                </span>
                            </div>
                            <div class="flex items-center justify-between p-2.5 rounded-lg bg-[#F8F9FA] border border-[#E5E7EB]/60">
                                <span class="text-[#374151] font-mono font-medium text-[11px]">KC240810084203</span>
                                <span class="px-2 py-0.5 rounded text-[10px] font-semibold bg-[#ECFDF5] text-[#059669] border border-[#A7F3D0]">
                                    Terkirim
                                </span>
                            </div>
                        </div>

                        <div class="text-[11px] text-[#9CA3AF] text-center mt-5">
                            Ilustrasi dashboard KirimCepat Business
                        </div>
                    </div>
                </div>

            </div>
        </section>

        {{-- (6) Tiga Kolom Keunggulan Kepercayaan --}}
        <section id="bantuan" class="py-20 lg:py-24 bg-white border-t border-[#E5E7EB]">
            <div class="max-w-7xl mx-auto px-6">

                {{-- Header --}}
                <div class="mb-14">
                    <span class="text-[11px] font-bold text-[#F26722] uppercase tracking-wider block mb-1">KENAPA KIRIMCEPAT?</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-[#111827] tracking-tight">
                        Setiap paket, kami jaga sepenuh hati.
                    </h2>
                </div>

                {{-- 3 Kolom Fitur Berikon Garis Tipis --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-10">

                    {{-- Aman & Terlindungi --}}
                    <div>
                        <div class="w-8 h-8 flex items-center justify-center text-[#F26722] mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#111827] mb-2">Aman &amp; terlindungi</h3>
                        <p class="text-xs text-[#6B7280] leading-relaxed">
                            Setiap paket ditangani dengan standar keamanan terbaik.
                        </p>
                    </div>

                    {{-- Pelacakan Real-time --}}
                    <div>
                        <div class="w-8 h-8 flex items-center justify-center text-[#F26722] mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#111827] mb-2">Pelacakan real-time</h3>
                        <p class="text-xs text-[#6B7280] leading-relaxed">
                            Pantau perjalanan paket kapan saja dengan status yang jelas.
                        </p>
                    </div>

                    {{-- Bantuan Responsif --}}
                    <div>
                        <div class="w-8 h-8 flex items-center justify-center text-[#F26722] mb-4">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                        </div>
                        <h3 class="text-base font-bold text-[#111827] mb-2">Bantuan responsif</h3>
                        <p class="text-xs text-[#6B7280] leading-relaxed">
                            Tim kami siap membantu saat kamu membutuhkannya.
                        </p>
                    </div>

                </div>

            </div>
        </section>

        {{-- (7) Banner CTA Penutup Berlatar Krem / Oranye Pucat (#FFF7ED) --}}
        <section class="py-14 sm:py-16 bg-brand-50 border-y border-[#FFEDD5]">
            <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-6">
                <div>
                    <span class="text-[11px] font-bold text-[#F26722] uppercase tracking-wider block mb-1">Siap mengirim hari ini?</span>
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#111827] tracking-tight mb-1.5">
                        Paketmu, prioritas kami.
                    </h2>
                    <p class="text-xs sm:text-sm text-[#4B5563]">
                        Mulai pengiriman pertamamu bersama KirimCepat.
                    </p>
                </div>
                <a href="{{ auth()->check() ? route('customer.shipments.create') : route('register') }}"
                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-[#F26722] hover:bg-[#DC530F] text-white font-semibold text-sm shadow-xs transition shrink-0">
                    <span>Kirim Paket Sekarang</span>
                    <span class="text-xs">→</span>
                </a>
            </div>
        </section>
    </main>

    {{-- (8) Footer Putih Bersih --}}
    <footer class="bg-white border-t border-[#E5E7EB] pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">

            {{-- Kolom Kiri: Logo Resmi KirimCepat & Deskripsi Singkat Sesuai Gambar --}}
            <div class="space-y-3">
                <x-logo href="{{ route('home') }}" size="md" />
                <p class="text-xs text-[#6B7280] leading-relaxed max-w-xs">
                    Menghubungkan paketmu ke seluruh Jawa Timur, lebih cepat dan lebih mudah.
                </p>
            </div>

            {{-- Kolom Tautan: Perusahaan --}}
            <div>
                <div class="text-xs font-bold text-[#111827] uppercase tracking-wider mb-3">Perusahaan</div>
                <ul class="space-y-2.5 text-xs text-[#6B7280]">
                    <li><a href="#cara-kerja" class="hover:text-[#F26722] transition-colors">Tentang Kami</a></li>
                    <li><a href="#bisnis" class="hover:text-[#F26722] transition-colors">Untuk Bisnis</a></li>
                    <li><a href="#cara-kerja" class="hover:text-[#F26722] transition-colors">Cara Kerja</a></li>
                </ul>
            </div>

            {{-- Kolom Tautan: Layanan --}}
            <div>
                <div class="text-xs font-bold text-[#111827] uppercase tracking-wider mb-3">Layanan</div>
                <ul class="space-y-2.5 text-xs text-[#6B7280]">
                    <li><a href="#layanan" class="hover:text-[#F26722] transition-colors">Same Day</a></li>
                    <li><a href="#layanan" class="hover:text-[#F26722] transition-colors">Next Day</a></li>
                    <li><a href="#layanan" class="hover:text-[#F26722] transition-colors">Kargo</a></li>
                </ul>
            </div>

            {{-- Kolom Tautan: Bantuan --}}
            <div>
                <div class="text-xs font-bold text-[#111827] uppercase tracking-wider mb-3">Bantuan</div>
                <ul class="space-y-2.5 text-xs text-[#6B7280]">
                    <li><a href="#beranda" class="hover:text-[#F26722] transition-colors">Cek Ongkir</a></li>
                    <li><a href="{{ route('tracking.index') }}" class="hover:text-[#F26722] transition-colors">Lacak Paket</a></li>
                    <li><a href="https://wa.me/628123456789" target="_blank" class="hover:text-[#F26722] transition-colors">Hubungi Kami</a></li>
                </ul>
            </div>

        </div>

        {{-- Hak Cipta Bawah --}}
        <div class="max-w-7xl mx-auto px-6 pt-8 border-t border-[#E5E7EB] text-xs text-[#9CA3AF]">
            © 2026 KirimCepat. Semua hak dilindungi.
        </div>
    </footer>

    {{-- Script Interaktif Cek Ongkir & Lacak Resi --}}
    <script>
        function switchWidgetTab(tab) {
            const btnOngkir = document.getElementById('tab-cek-ongkir');
            const btnLacak = document.getElementById('tab-lacak-resi');
            const contentOngkir = document.getElementById('content-cek-ongkir');
            const contentLacak = document.getElementById('content-lacak-resi');

            if (tab === 'ongkir') {
                btnOngkir.className = 'py-2 text-center text-xs font-semibold rounded-lg transition-all duration-150 bg-white text-[#111827] shadow-xs cursor-pointer';
                btnLacak.className = 'py-2 text-center text-xs font-medium rounded-lg transition-all duration-150 text-[#6B7280] hover:text-[#111827] cursor-pointer';
                contentOngkir.classList.remove('hidden');
                contentLacak.classList.add('hidden');
            } else {
                btnLacak.className = 'py-2 text-center text-xs font-semibold rounded-lg transition-all duration-150 bg-white text-[#111827] shadow-xs cursor-pointer';
                btnOngkir.className = 'py-2 text-center text-xs font-medium rounded-lg transition-all duration-150 text-[#6B7280] hover:text-[#111827] cursor-pointer';
                contentLacak.classList.remove('hidden');
                contentOngkir.classList.add('hidden');
            }
        }

        function focusTrackResi() {
            switchWidgetTab('lacak');
            const card = document.getElementById('hero-widget-card');
            card.scrollIntoView({ behavior: 'smooth', block: 'center' });
            setTimeout(() => {
                document.getElementById('resi_input')?.focus();
            }, 300);
        }

        async function handleCekOngkir(e) {
            e.preventDefault();
            const btn = document.getElementById('btn-submit-ongkir');
            const origin = document.getElementById('origin_city').value;
            const destination = document.getElementById('destination_city').value;
            const weight = document.getElementById('weight').value;
            const hasilDiv = document.getElementById('hasil-ongkir');
            const listDiv = document.getElementById('rates-list');

            btn.disabled = true;
            btn.innerHTML = '<span>Menghitung...</span>';

            try {
                const response = await fetch("{{ route('api.cek-ongkir') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ origin, destination, weight })
                });

                const data = await response.json();

                if (data.success && data.rates) {
                    listDiv.innerHTML = data.rates.map(rate => `
                        <div class="flex items-center justify-between p-3 rounded-lg bg-[#F8F9FA] border border-[#E5E7EB]">
                            <div>
                                <div class="font-bold text-[#111827] text-xs flex items-center gap-1.5">
                                    <span>${rate.name}</span>
                                    ${rate.badge ? `<span class="text-[9px] bg-[#FFF7ED] text-[#F26722] px-1.5 py-0.5 rounded font-bold border border-[#FFEDD5]">${rate.badge}</span>` : ''}
                                </div>
                                <div class="text-[11px] text-[#6B7280]">Estimasi: ${rate.estimate_days}</div>
                            </div>
                            <div class="text-right">
                                <div class="font-extrabold text-[#F26722] text-sm">${rate.formatted_cost}</div>
                            </div>
                        </div>
                    `).join('');

                    hasilDiv.classList.remove('hidden');
                }
            } catch (err) {
                console.error(err);
                alert('Gagal menghitung tarif. Silakan coba kembali.');
            } finally {
                btn.disabled = false;
                btn.innerHTML = '<span>Cek Tarif</span><span class="text-xs">→</span>';
            }
        }
    </script>
</x-guest-layout>
