<x-guest-layout title="KirimCepat - Ekspedisi Andalan Jawa Timur">
    {{-- Header / Navbar --}}
    <header class="sticky top-0 z-40 bg-white/95 backdrop-blur-md border-b border-slate-100">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">
            {{-- Logo --}}
            <x-logo href="{{ route('home') }}" size="md" />

            {{-- Navigasi Menu Tengah --}}
            <nav class="hidden md:flex items-center gap-8 text-sm font-semibold text-slate-600">
                <a href="#beranda" class="text-[#F26722] hover:text-[#DC530F] transition">Beranda</a>
                <a href="#layanan" class="hover:text-slate-900 transition">Layanan</a>
                <a href="#cara-kerja" class="hover:text-slate-900 transition">Cara Kerja</a>
                <a href="#bisnis" class="hover:text-slate-900 transition">Untuk Bisnis</a>
                <a href="#bantuan" class="hover:text-slate-900 transition">Bantuan</a>
            </nav>

            {{-- Tombol Masuk & Daftar --}}
            <div class="flex items-center gap-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-full bg-[#131B1E] hover:bg-slate-800 text-white text-xs font-bold transition">
                            Dashboard Admin →
                        </a>
                    @else
                        <a href="{{ route('customer.dashboard') }}" class="px-5 py-2.5 rounded-full bg-[#F26722] hover:bg-[#DC530F] text-white text-xs font-bold transition shadow-xs">
                            Dashboard Saya →
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 text-sm font-bold text-slate-700 hover:text-[#F26722] transition">
                        Masuk
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-full bg-[#F26722] hover:bg-[#DC530F] text-white text-xs font-bold transition shadow-xs hover:shadow-md">
                        Buat akun
                    </a>
                @endauth
            </div>
        </div>
    </header>

    {{-- Hero Section --}}
    <section id="beranda" class="pt-8 pb-16 lg:py-20 bg-gradient-to-b from-[#FDF8F5] to-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            
            {{-- Teks Hero Kiri --}}
            <div class="lg:col-span-7 space-y-6">
                <span class="inline-flex items-center px-3.5 py-1.5 rounded-full text-xs font-extrabold bg-[#FFF4ED] text-[#F26722] border border-orange-200 tracking-wide">
                    Ekspedisi andalan Jawa Timur
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold text-[#131B1E] tracking-tight leading-[1.15]">
                    Kirim paket jadi<br>
                    lebih cepat <span class="text-[#F26722]">& tenang.</span>
                </h1>

                <p class="text-base sm:text-lg text-slate-600 max-w-xl leading-relaxed">
                    Solusi pengiriman terpercaya ke seluruh Jawa Timur. Jemput di depan pintu, lacak secara real-time, sampai tujuan tepat waktu.
                </p>

                <div class="flex flex-wrap items-center gap-4 pt-2">
                    <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}" 
                        class="px-7 py-3.5 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-md hover:shadow-lg transition inline-flex items-center gap-2">
                        <span>Kirim Sekarang</span>
                        <span>→</span>
                    </a>
                    <a href="{{ route('tracking.index') }}" 
                        class="px-7 py-3.5 rounded-2xl bg-white hover:bg-slate-50 border border-slate-200 text-slate-800 font-bold text-sm shadow-xs transition inline-flex items-center gap-2">
                        <span>Lacak Paket</span>
                        <span>↗</span>
                    </a>
                </div>
            </div>

            {{-- Widget Box Kanan: Cek Ongkir & Lacak Resi (Sesuai Desain Halaman 4 PDF) --}}
            <div class="lg:col-span-5">
                <div class="bg-white rounded-3xl p-6 lg:p-7 shadow-xl border border-slate-200/80">
                    {{-- Toggle Tab Widget --}}
                    <div class="grid grid-cols-2 p-1 bg-slate-100 rounded-2xl mb-6">
                        <button type="button" id="tab-cek-ongkir" onclick="switchWidgetTab('ongkir')" 
                            class="py-2 text-center text-xs font-bold rounded-xl transition bg-white text-[#131B1E] shadow-xs">
                            Cek Ongkir
                        </button>
                        <button type="button" id="tab-lacak-resi" onclick="switchWidgetTab('lacak')" 
                            class="py-2 text-center text-xs font-semibold rounded-xl transition text-slate-500 hover:text-slate-800">
                            Lacak Resi
                        </button>
                    </div>

                    {{-- Konten Tab 1: Cek Ongkir --}}
                    <div id="content-cek-ongkir" class="space-y-4">
                        <div class="text-base font-bold text-[#131B1E]">
                            Pengirimanmu mulai di sini.
                        </div>

                        <form id="form-cek-ongkir" onsubmit="handleCekOngkir(event)" class="space-y-3.5">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kota asal</label>
                                <select id="origin_city" name="origin" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                    @foreach($cities as $c)
                                        <option value="{{ $c }}" {{ $c === 'Surabaya' ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Kota tujuan</label>
                                <select id="destination_city" name="destination" class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                    @foreach($cities as $c)
                                        <option value="{{ $c }}" {{ $c === 'Malang' ? 'selected' : '' }}>{{ $c }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Berat paket (kg)</label>
                                <div class="relative">
                                    <input type="number" id="weight" name="weight" value="1" min="0.1" step="0.1" required
                                        class="w-full px-3.5 py-2.5 pr-12 rounded-xl border border-slate-200 text-sm font-medium focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                                    <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-xs font-semibold text-slate-400">kg</span>
                                </div>
                            </div>

                            <button type="submit" id="btn-submit-ongkir" class="w-full py-3 px-4 rounded-xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                                <span>Cek Tarif</span>
                                <span>→</span>
                            </button>
                        </form>

                        {{-- Hasil Kalkulasi Cepat --}}
                        <div id="hasil-ongkir" class="hidden mt-4 pt-4 border-t border-slate-100 space-y-2">
                            <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Hasil Estimasi Tarif</div>
                            <div id="rates-list" class="space-y-2">
                                {{-- Diisi via JavaScript AJAX --}}
                            </div>
                        </div>

                        <div class="text-[11px] text-slate-400 text-center pt-2">
                            Layanan pengiriman ke seluruh Jawa Timur.
                        </div>
                    </div>

                    {{-- Konten Tab 2: Lacak Resi --}}
                    <div id="content-lacak-resi" class="hidden space-y-4">
                        <div class="text-base font-bold text-[#131B1E]">
                            Lacak kirimanmu seketika.
                        </div>
                        <p class="text-xs text-slate-500">
                            Masukkan nomor resi KirimCepat (contoh: KC20261117000128) untuk memantau status terkini.
                        </p>

                        <form action="{{ route('tracking.index') }}" method="GET" class="space-y-3.5">
                            <div>
                                <label class="block text-[11px] font-bold text-slate-500 uppercase tracking-wider mb-1">Nomor Resi</label>
                                <input type="text" name="resi" placeholder="KC20261117000128" required
                                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-sm font-mono focus:ring-2 focus:ring-[#F26722] focus:outline-none">
                            </div>

                            <button type="submit" class="w-full py-3 px-4 rounded-xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-sm transition flex items-center justify-center gap-2">
                                <span>Lacak Paket</span>
                                <span>→</span>
                            </button>
                        </form>
                    </div>

                </div>
            </div>

        </div>
    </section>

    {{-- Stats Bar (20K+, 98%, 35+) --}}
    <section class="border-y border-slate-200/80 bg-white py-8">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
            <div class="flex items-center justify-center md:justify-start gap-4">
                <div class="text-4xl font-extrabold text-[#131B1E]">20K+</div>
                <div class="text-xs text-slate-500 font-medium">Paket terkirim<br>dengan aman</div>
            </div>
            <div class="flex items-center justify-center md:justify-start gap-4 md:border-l border-slate-200 md:pl-8">
                <div class="text-4xl font-extrabold text-[#131B1E]">98%</div>
                <div class="text-xs text-slate-500 font-medium">Tepat waktu<br>sesuai jadwal</div>
            </div>
            <div class="flex items-center justify-center md:justify-start gap-4 md:border-l border-slate-200 md:pl-8">
                <div class="text-4xl font-extrabold text-[#131B1E]">35+</div>
                <div class="text-xs text-slate-500 font-medium">Kota & daerah<br>terjangkau di Jatim</div>
            </div>
        </div>
    </section>

    {{-- Section LAYANAN KAMI (Same Day, Next Day, Kargo) --}}
    <section id="layanan" class="py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-6">
            <div class="flex flex-col md:flex-row md:items-end justify-between mb-12 gap-4">
                <div>
                    <span class="text-xs font-extrabold text-[#F26722] uppercase tracking-wider">LAYANAN KAMI</span>
                    <h2 class="text-3xl lg:text-4xl font-extrabold text-[#131B1E] tracking-tight mt-1">
                        Pengiriman mudah,<br>untuk setiap kebutuhan.
                    </h2>
                </div>
                <p class="text-sm text-slate-500 max-w-md">
                    Dari paket pribadi sampai kebutuhan bisnis, kami memastikan setiap kiriman tiba dengan aman dan tepat waktu.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                {{-- Same Day --}}
                <div class="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-extrabold text-[#131B1E]">Same Day</h3>
                            <span class="px-2.5 py-1 rounded-full text-[10px] font-extrabold bg-[#FFF4ED] text-[#F26722]">
                                PALING POPULER
                            </span>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6">
                            Paket tiba di hari yang sama untuk pengiriman dalam kota.
                        </p>
                        <div class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-xs font-semibold text-slate-700 mb-6">
                            ⏱ 6–8 jam
                        </div>
                    </div>
                    <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] text-slate-400">Mulai dari</div>
                            <div class="text-lg font-extrabold text-[#131B1E]">Rp12.000</div>
                        </div>
                        <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}" class="text-xs font-bold text-[#F26722] hover:underline inline-flex items-center gap-1">
                            Pilih layanan ↗
                        </a>
                    </div>
                </div>

                {{-- Next Day --}}
                <div class="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-extrabold text-[#131B1E]">Next Day</h3>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6">
                            Solusi ekonomis dengan estimasi tiba keesokan harinya.
                        </p>
                        <div class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-xs font-semibold text-slate-700 mb-6">
                            ⏱ 1–2 hari
                        </div>
                    </div>
                    <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] text-slate-400">Mulai dari</div>
                            <div class="text-lg font-extrabold text-[#131B1E]">Rp8.000</div>
                        </div>
                        <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}" class="text-xs font-bold text-[#F26722] hover:underline inline-flex items-center gap-1">
                            Pilih layanan ↗
                        </a>
                    </div>
                </div>

                {{-- Kargo --}}
                <div class="bg-white rounded-3xl p-7 border border-slate-200/80 shadow-sm hover:shadow-md transition flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-xl font-extrabold text-[#131B1E]">Kargo</h3>
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6">
                            Pengiriman barang besar dan berat dengan harga lebih hemat.
                        </p>
                        <div class="inline-flex items-center px-3 py-1 rounded-lg bg-slate-100 text-xs font-semibold text-slate-700 mb-6">
                            ⏱ 2–4 hari
                        </div>
                    </div>
                    <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                        <div>
                            <div class="text-[11px] text-slate-400">Mulai dari</div>
                            <div class="text-lg font-extrabold text-[#131B1E]">Rp4.500<span class="text-xs font-normal text-slate-400">/kg</span></div>
                        </div>
                        <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}" class="text-xs font-bold text-[#F26722] hover:underline inline-flex items-center gap-1">
                            Pilih layanan ↗
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section CARA KERJA (01, 02, 03, 04) --}}
    <section id="cara-kerja" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
            <div class="lg:col-span-5 space-y-4">
                <span class="text-xs font-extrabold text-[#F26722] uppercase tracking-wider">CARA KERJA</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-[#131B1E] tracking-tight">
                    Kirim paket<br>tanpa ribet.
                </h2>
                <p class="text-sm text-slate-500 leading-relaxed">
                    Hanya empat langkah sederhana, selanjutnya biar kami yang urus.
                </p>
                <div class="pt-4">
                    <a href="{{ auth()->check() ? route('customer.shipments.create') : route('login') }}" class="text-sm font-bold text-[#F26722] hover:underline inline-flex items-center gap-1.5">
                        Kirim Sekarang →
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-8">
                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-100">
                    <div class="text-2xl font-black text-[#F26722] mb-3 font-mono">01</div>
                    <div class="font-bold text-slate-800 text-base mb-1">Isi data pengiriman</div>
                    <p class="text-xs text-slate-500 leading-relaxed">Masukkan detail pengirim, penerima, dan paket.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-100">
                    <div class="text-2xl font-black text-[#F26722] mb-3 font-mono">02</div>
                    <div class="font-bold text-slate-800 text-base mb-1">Pilih layanan</div>
                    <p class="text-xs text-slate-500 leading-relaxed">Sesuaikan kecepatan dan biaya dengan kebutuhanmu.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-100">
                    <div class="text-2xl font-black text-[#F26722] mb-3 font-mono">03</div>
                    <div class="font-bold text-slate-800 text-base mb-1">Kurir menjemput</div>
                    <p class="text-xs text-slate-500 leading-relaxed">Kurir kami datang mengambil paket di lokasimu.</p>
                </div>

                <div class="p-6 rounded-2xl bg-slate-50/70 border border-slate-100">
                    <div class="text-2xl font-black text-[#F26722] mb-3 font-mono">04</div>
                    <div class="font-bold text-slate-800 text-base mb-1">Paket sampai</div>
                    <p class="text-xs text-slate-500 leading-relaxed">Pantau perjalanan paket hingga tiba dengan aman.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Section KIRIMCEPAT BUSINESS --}}
    <section id="bisnis" class="py-20 bg-[#F8FAFC]">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span class="text-xs font-extrabold text-[#F26722] uppercase tracking-wider">KIRIMCEPAT BUSINESS</span>
                <h2 class="text-3xl lg:text-4xl font-extrabold text-[#131B1E] tracking-tight">
                    Partner logistik yang<br>tumbuh bersama bisnismu.
                </h2>
                <p class="text-sm text-slate-600 leading-relaxed">
                    Kelola ratusan pengiriman dalam satu dashboard. Lebih efisien, transparan, dan mudah dipantau.
                </p>

                <div class="space-y-3 pt-2">
                    <div class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                        <span class="text-[#F26722]">✓</span> Dashboard pengiriman terpusat
                    </div>
                    <div class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                        <span class="text-[#F26722]">✓</span> Rekap & laporan otomatis
                    </div>
                    <div class="flex items-center gap-3 text-sm font-semibold text-slate-700">
                        <span class="text-[#F26722]">✓</span> Dukungan prioritas
                    </div>
                </div>

                <div class="pt-2">
                    <a href="{{ route('register') }}" class="px-6 py-3 rounded-2xl bg-[#131B1E] hover:bg-slate-800 text-white font-bold text-xs shadow-sm transition inline-flex items-center gap-2">
                        <span>Pelajari untuk Bisnis</span>
                        <span>→</span>
                    </a>
                </div>
            </div>

            {{-- Ilustrasi Dashboard Kartu Kanan --}}
            <div class="lg:col-span-6">
                <div class="bg-white rounded-3xl p-6 lg:p-8 shadow-xl border border-slate-200/80">
                    <div class="flex items-center justify-between mb-4 border-b border-slate-100 pb-3">
                        <div>
                            <span class="text-[11px] text-slate-400 font-bold uppercase tracking-wider">Ringkasan hari ini</span>
                            <div class="text-base font-bold text-slate-800">Halo, Bisnis Maju</div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                            Aktif
                        </span>
                    </div>

                    <div class="grid grid-cols-3 gap-3 mb-6">
                        <div class="p-3 rounded-xl bg-slate-50 border border-slate-100">
                            <div class="text-[11px] text-slate-400">Total Kiriman</div>
                            <div class="text-lg font-bold text-slate-800">1.248</div>
                        </div>
                        <div class="p-3 rounded-xl bg-orange-50/50 border border-orange-100">
                            <div class="text-[11px] text-slate-400">Dalam Proses</div>
                            <div class="text-lg font-bold text-[#F26722]">186</div>
                        </div>
                        <div class="p-3 rounded-xl bg-emerald-50/50 border border-emerald-100">
                            <div class="text-[11px] text-slate-400">Terkirim</div>
                            <div class="text-lg font-bold text-emerald-700">1.062</div>
                        </div>
                    </div>

                    <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Pengiriman terbaru</div>
                    <div class="space-y-2 text-xs">
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 font-mono">
                            <span class="text-slate-700 font-semibold">KC240520123456</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Diproses</span>
                        </div>
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 font-mono">
                            <span class="text-slate-700 font-semibold">KC240520118902</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-amber-100 text-amber-800">Diproses</span>
                        </div>
                        <div class="flex items-center justify-between p-2.5 rounded-xl bg-slate-50 font-mono">
                            <span class="text-slate-700 font-semibold">KC240519994201</span>
                            <span class="px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">Terkirim</span>
                        </div>
                    </div>

                    <div class="text-[10px] text-slate-400 text-center mt-4">
                        Ilustrasi dashboard KirimCepat Business
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Section KENAPA KIRIMCEPAT? --}}
    <section id="bantuan" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-6">
            <div class="text-center max-w-xl mx-auto mb-16 space-y-2">
                <span class="text-xs font-extrabold text-[#F26722] uppercase tracking-wider">KENAPA KIRIMCEPAT?</span>
                <h2 class="text-3xl font-extrabold text-[#131B1E] tracking-tight">
                    Setiap paket, kami jaga sepenuh hati.
                </h2>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="p-8 rounded-3xl bg-slate-50/70 border border-slate-100 text-center md:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF4ED] text-[#F26722] flex items-center justify-center mb-6 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                    </div>
                    <div class="text-lg font-bold text-slate-800 mb-2">Aman & terlindungi</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Setiap paket ditangani dengan standar keamanan terbaik dan jaminan perlindungan utuh.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50/70 border border-slate-100 text-center md:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF4ED] text-[#F26722] flex items-center justify-center mb-6 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <div class="text-lg font-bold text-slate-800 mb-2">Pelacakan real-time</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Pantau perjalanan paket kapan saja dengan status lokasi yang jelas dan terverifikasi.
                    </p>
                </div>

                <div class="p-8 rounded-3xl bg-slate-50/70 border border-slate-100 text-center md:text-left">
                    <div class="w-12 h-12 rounded-2xl bg-[#FFF4ED] text-[#F26722] flex items-center justify-center mb-6 mx-auto md:mx-0">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                    </div>
                    <div class="text-lg font-bold text-slate-800 mb-2">Bantuan responsif</div>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        Tim kami siap membantu saat kamu membutuhkannya melalui saluran dukungan langsung.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- Banner Call To Action (Paketmu, prioritas kami.) --}}
    <section class="py-16 bg-[#FFF4ED] border-t border-orange-100">
        <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-8">
            <div>
                <span class="text-xs font-bold text-[#F26722] uppercase tracking-wider">Siap mengirim hari ini?</span>
                <h2 class="text-3xl font-extrabold text-[#131B1E] tracking-tight mt-1 mb-2">
                    Paketmu, prioritas kami.
                </h2>
                <p class="text-sm text-slate-600">
                    Mulai pengiriman pertamamu bersama KirimCepat sekarang.
                </p>
            </div>
            <a href="{{ auth()->check() ? route('customer.shipments.create') : route('register') }}" 
                class="px-8 py-4 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-md hover:shadow-lg transition shrink-0 inline-flex items-center gap-2">
                <span>Kirim Paket Sekarang</span>
                <span>→</span>
            </a>
        </div>
    </section>

    {{-- Footer Resmi KirimCepat --}}
    <footer class="bg-white border-t border-slate-200/80 pt-16 pb-12">
        <div class="max-w-7xl mx-auto px-6 grid grid-cols-1 md:grid-cols-4 gap-10 mb-12">
            <div class="space-y-4">
                <x-logo href="{{ route('home') }}" size="md" />
                <p class="text-xs text-slate-500 leading-relaxed">
                    Menghubungkan paketmu ke seluruh Jawa Timur, lebih cepat dan lebih mudah.
                </p>
            </div>

            <div>
                <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-4">Perusahaan</div>
                <ul class="space-y-2.5 text-xs text-slate-500 font-medium">
                    <li><a href="#cara-kerja" class="hover:text-[#F26722] transition">Tentang Kami</a></li>
                    <li><a href="#bisnis" class="hover:text-[#F26722] transition">Untuk Bisnis</a></li>
                    <li><a href="#cara-kerja" class="hover:text-[#F26722] transition">Cara Kerja</a></li>
                </ul>
            </div>

            <div>
                <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-4">Layanan</div>
                <ul class="space-y-2.5 text-xs text-slate-500 font-medium">
                    <li><a href="#layanan" class="hover:text-[#F26722] transition">Same Day</a></li>
                    <li><a href="#layanan" class="hover:text-[#F26722] transition">Next Day</a></li>
                    <li><a href="#layanan" class="hover:text-[#F26722] transition">Kargo</a></li>
                </ul>
            </div>

            <div>
                <div class="text-xs font-bold text-slate-800 uppercase tracking-wider mb-4">Bantuan</div>
                <ul class="space-y-2.5 text-xs text-slate-500 font-medium">
                    <li><a href="#beranda" class="hover:text-[#F26722] transition">Cek Ongkir</a></li>
                    <li><a href="{{ route('tracking.index') }}" class="hover:text-[#F26722] transition">Lacak Paket</a></li>
                    <li><a href="https://wa.me/628123456789" target="_blank" class="hover:text-[#F26722] transition">Hubungi Kami</a></li>
                </ul>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-6 pt-8 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-400">
            <div>© 2026 KirimCepat. Semua hak dilindungi.</div>
            <div>Wilayah Operasional: Seluruh Kota & Kabupaten Jawa Timur</div>
        </div>
    </footer>

    {{-- Script Interaktif Widget --}}
    <script>
        function switchWidgetTab(tab) {
            const btnOngkir = document.getElementById('tab-cek-ongkir');
            const btnLacak = document.getElementById('tab-lacak-resi');
            const contentOngkir = document.getElementById('content-cek-ongkir');
            const contentLacak = document.getElementById('content-lacak-resi');

            if (tab === 'ongkir') {
                btnOngkir.className = 'py-2 text-center text-xs font-bold rounded-xl transition bg-white text-[#131B1E] shadow-xs';
                btnLacak.className = 'py-2 text-center text-xs font-semibold rounded-xl transition text-slate-500 hover:text-slate-800';
                contentOngkir.classList.remove('hidden');
                contentLacak.classList.add('hidden');
            } else {
                btnLacak.className = 'py-2 text-center text-xs font-bold rounded-xl transition bg-white text-[#131B1E] shadow-xs';
                btnOngkir.className = 'py-2 text-center text-xs font-semibold rounded-xl transition text-slate-500 hover:text-slate-800';
                contentLacak.classList.remove('hidden');
                contentOngkir.classList.add('hidden');
            }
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
                        <div class="flex items-center justify-between p-3 rounded-xl bg-slate-50 border border-slate-200">
                            <div>
                                <div class="font-bold text-slate-800 text-xs">${rate.name} ${rate.badge ? `<span class="ml-1 text-[9px] bg-orange-100 text-[#F26722] px-1.5 py-0.5 rounded font-extrabold">${rate.badge}</span>` : ''}</div>
                                <div class="text-[11px] text-slate-400">Estimasi: ${rate.estimate_days}</div>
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
                btn.innerHTML = '<span>Cek Tarif</span><span>→</span>';
            }
        }
    </script>
</x-guest-layout>
