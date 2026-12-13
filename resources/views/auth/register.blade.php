<x-guest-layout title="Daftar Akun - KirimCepat">
    <div class="min-h-screen flex flex-col lg:flex-row bg-[#FDF8F5]">
        
        {{-- Sisi Kiri: Branding & Informasi Desain (Sesuai Halaman 2 PDF) --}}
        <div class="lg:w-1/2 p-8 lg:p-14 flex flex-col justify-between bg-[#FDF8F5] border-b lg:border-b-0 lg:border-r border-orange-100/70">
            <div>
                <div class="mb-10">
                    <x-logo size="lg" href="{{ route('home') }}" />
                </div>

                <div class="max-w-lg">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-[#F26722] mb-3">
                        EKSPEDISI ANDALAN JAWA TIMUR
                    </span>
                    <h1 class="text-3xl lg:text-5xl font-extrabold text-[#131B1E] leading-tight mb-4 tracking-tight">
                        Langkah kecil untuk<br>
                        <span class="text-[#F26722]">kiriman berikutnya.</span>
                    </h1>
                    <p class="text-base text-slate-600 mb-8 leading-relaxed">
                        Satu akun untuk setiap kebutuhan pengirimanmu. Dari depan pintu sampai ke tangan penerima.
                    </p>

                    {{-- Kartu Cuplikan Tracking Paket --}}
                    <div class="bg-white rounded-3xl p-6 shadow-sm border border-orange-100/80 mb-10 transition hover:shadow-md">
                        <div class="flex items-center justify-between mb-3">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">PENGIRIMANMU, TERPANTAU</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-orange-50 text-[#F26722] border border-orange-200">
                                Diantar
                            </span>
                        </div>
                        <div class="text-xl font-bold text-[#131B1E] mb-1">
                            Surabaya <span class="text-[#F26722]">→</span> Malang
                        </div>
                        <div class="text-xs text-slate-400 font-mono mb-5">
                            KC20261117000128 · Next Day
                        </div>

                        {{-- Timeline Tracker Bar --}}
                        <div class="relative flex items-center justify-between mb-4 px-1">
                            <div class="absolute left-0 right-0 top-1/2 h-0.5 bg-[#F26722]/30 -translate-y-1/2 z-0"></div>
                            
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-3.5 h-3.5 rounded-full bg-[#F26722] ring-4 ring-orange-100"></div>
                                <span class="text-[11px] font-semibold text-slate-600 mt-1">Dibuat</span>
                            </div>
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-3.5 h-3.5 rounded-full bg-[#F26722] ring-4 ring-orange-100"></div>
                                <span class="text-[11px] font-semibold text-slate-600 mt-1">Dijemput</span>
                            </div>
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-3.5 h-3.5 rounded-full bg-[#F26722] ring-4 ring-orange-100"></div>
                                <span class="text-[11px] font-semibold text-slate-600 mt-1">Transit</span>
                            </div>
                            <div class="relative z-10 flex flex-col items-center">
                                <div class="w-3.5 h-3.5 rounded-full bg-[#F26722] ring-4 ring-orange-200 animate-pulse"></div>
                                <span class="text-[11px] font-bold text-[#F26722] mt-1">Diantar</span>
                            </div>
                        </div>

                        <div class="text-xs text-[#F26722] font-semibold bg-[#FFF4ED] px-3.5 py-2 rounded-xl text-center">
                            Estimasi tiba hari ini · Paketmu, prioritas kami.
                        </div>
                    </div>

                    {{-- Metrik Bawah --}}
                    <div class="grid grid-cols-3 gap-4 border-t border-orange-100/80 pt-6">
                        <div>
                            <div class="text-2xl font-extrabold text-[#131B1E]">20K+</div>
                            <div class="text-xs text-slate-500 font-medium">Paket terkirim</div>
                        </div>
                        <div>
                            <div class="text-2xl font-extrabold text-[#131B1E]">98%</div>
                            <div class="text-xs text-slate-500 font-medium">Tepat waktu</div>
                        </div>
                        <div>
                            <div class="text-2xl font-extrabold text-[#131B1E]">35+</div>
                            <div class="text-xs text-slate-500 font-medium">Kota terjangkau</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="text-xs text-slate-400 mt-10">
                © 2026 KirimCepat · Jawa Timur
            </div>
        </div>

        {{-- Sisi Kanan: Form Registrasi Pelanggan --}}
        <div class="lg:w-1/2 p-8 lg:p-14 flex flex-col justify-between bg-white overflow-y-auto">
            {{-- Top Link Navigasi --}}
            <div class="flex items-center justify-between gap-3 text-xs font-bold mb-6">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl bg-[#FFF4ED] text-[#F26722] border border-orange-200 hover:bg-[#F26722] hover:text-white hover:border-[#F26722] transition inline-flex items-center gap-1.5 shadow-2xs">
                    ← Kembali ke beranda
                </a>
                <span class="text-slate-400 font-semibold">
                    Khusus akun pelanggan
                </span>
            </div>

            <div class="max-w-md w-full mx-auto my-auto py-4">
                {{-- Judul Halaman --}}
                <div class="mb-6">
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-[#131B1E] mb-2 tracking-tight">
                        Buat akun KirimCepat.
                    </h2>
                    <p class="text-sm text-slate-500">
                        Daftar sekali, kelola semua kirimanmu.
                    </p>
                </div>

                {{-- Tab Navigasi Masuk / Buat Akun --}}
                <div class="grid grid-cols-2 p-1.5 bg-slate-100 rounded-2xl mb-6">
                    <a href="{{ route('login') }}" class="py-2.5 text-center text-sm font-semibold text-slate-500 hover:text-slate-800 transition">
                        Masuk
                    </a>
                    <div class="py-2.5 text-center text-sm font-bold text-[#131B1E] bg-white rounded-xl shadow-xs">
                        Buat akun
                    </div>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Tombol Google --}}
                <button type="button" class="w-full flex items-center justify-center gap-3 py-3 px-4 rounded-2xl border border-slate-200 hover:bg-slate-50 transition text-sm font-semibold text-slate-700 mb-5">
                    <svg class="w-5 h-5" viewBox="0 0 24 24">
                        <path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.8-2.4 3.65v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.14z"/>
                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.1-6.72-4.93H1.24v3.15C3.26 21.36 7.33 24 12 24z"/>
                        <path fill="#FBBC05" d="M5.28 14.27c-.25-.72-.38-1.49-.38-2.27s.13-1.55.38-2.27V6.58H1.24C.45 8.16 0 9.94 0 12s.45 3.84 1.24 5.42l4.04-3.15z"/>
                        <path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.33 0 3.26 2.64 1.24 6.58l4.04 3.15c.95-2.83 3.6-4.98 6.72-4.98z"/>
                    </svg>
                    <span>Daftar dengan Google</span>
                </button>

                <div class="relative flex items-center justify-center mb-6">
                    <div class="border-t border-slate-200 w-full"></div>
                    <span class="bg-white px-3 text-xs font-medium text-slate-400 shrink-0">atau dengan email</span>
                </div>

                {{-- Form Registrasi --}}
                <form method="POST" action="{{ route('register') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Nama lengkap
                        </label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus
                            placeholder="Nama sesuai identitas"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Email
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="nama@email.com"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Nomor telepon
                        </label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                            placeholder="08xx xxxx xxxx"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Kata sandi
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="Minimal 8 karakter"
                                class="w-full px-4 py-3 pr-11 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                            <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Konfirmasi kata sandi
                        </label>
                        <div class="relative">
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="Ulangi kata sandi"
                                class="w-full px-4 py-3 pr-11 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                            <button type="button" onclick="togglePasswordVisibility('password_confirmation', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                        <p class="text-[11px] text-slate-400 mt-1">Gunakan kombinasi huruf dan angka agar lebih aman.</p>
                    </div>

                    <div class="pt-1">
                        <label class="flex items-start gap-2.5 cursor-pointer text-xs text-slate-600">
                            <input type="checkbox" name="terms" value="1" required class="w-4 h-4 mt-0.5 rounded text-[#F26722] border-slate-300 focus:ring-[#F26722]">
                            <span>
                                Saya menyetujui <a href="javascript:void(0)" class="text-[#F26722] font-semibold hover:underline">Syarat & Ketentuan</a> dan <a href="javascript:void(0)" class="text-[#F26722] font-semibold hover:underline">Kebijakan Privasi</a> KirimCepat.
                            </span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                            <span>Buat akun</span>
                            <span>→</span>
                        </button>
                    </div>
                </form>

                <div class="text-center text-xs text-slate-500 mt-6">
                    Sudah punya akun? 
                    <a href="{{ route('login') }}" class="font-bold text-[#F26722] hover:underline">
                        Masuk
                    </a>
                </div>
            </div>

            <div class="text-center text-xs text-slate-400 mt-8">
                Akses aman untuk pengiriman yang lebih tenang.
            </div>
        </div>

    </div>

    <script>
        function togglePasswordVisibility(fieldId, btn) {
            const input = document.getElementById(fieldId);
            if (input.type === 'password') {
                input.type = 'text';
                btn.classList.add('text-[#F26722]');
            } else {
                input.type = 'password';
                btn.classList.remove('text-[#F26722]');
            }
        }
    </script>
</x-guest-layout>
