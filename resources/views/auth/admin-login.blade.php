<x-guest-layout title="Masuk Administrator - KirimCepat">
    <div class="min-h-screen flex flex-col lg:flex-row bg-[#131B1E]">
        
        {{-- Sisi Kiri: Branding & Informasi Admin (Sesuai Halaman 3 PDF) --}}
        <div class="lg:w-1/2 p-8 lg:p-14 flex flex-col justify-between bg-[#131B1E] border-b lg:border-b-0 lg:border-r border-slate-800 text-white">
            <div>
                <div class="mb-10">
                    <x-logo size="lg" variant="white" href="{{ route('home') }}" />
                </div>

                <div class="max-w-lg">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-[#F26722] mb-3">
                        KIRIMCEPAT · AREA ADMIN
                    </span>
                    <h1 class="text-3xl lg:text-5xl font-extrabold text-white leading-tight mb-4 tracking-tight">
                        Kendali penuh untuk<br>
                        <span class="text-[#F26722]">setiap pengiriman.</span>
                    </h1>
                    <p class="text-base text-slate-300 mb-8 leading-relaxed">
                        Pantau operasional, kelola status, dan hubungkan setiap paket dengan kurir yang tepat.
                    </p>

                    {{-- Kartu Pusat Kendali Operasional (Putih) --}}
                    <div class="bg-white text-slate-900 rounded-3xl p-6 shadow-xl mb-8">
                        <div class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">
                            PUSAT KENDALI OPERASIONAL
                        </div>
                        <div class="text-lg font-bold text-[#131B1E] mb-5">
                            Setiap paket, terus bergerak.
                        </div>

                        {{-- 3 Kolom Statistik --}}
                        <div class="grid grid-cols-3 gap-3 mb-5 border-y border-slate-100 py-4">
                            <div>
                                <div class="text-2xl font-extrabold text-[#131B1E]">248</div>
                                <div class="text-xs text-slate-500 font-medium">Pengiriman hari ini</div>
                            </div>
                            <div>
                                <div class="text-2xl font-extrabold text-[#F26722]">170</div>
                                <div class="text-xs text-slate-500 font-medium">Paket aktif</div>
                            </div>
                            <div>
                                <div class="text-2xl font-extrabold text-emerald-600">78</div>
                                <div class="text-xs text-slate-500 font-medium">Diterima</div>
                            </div>
                        </div>

                        <div class="text-xs text-[#F26722] font-semibold bg-[#FFF4ED] px-3.5 py-2.5 rounded-xl text-center">
                            Jawa Timur · Operasional terpusat dalam satu dashboard
                        </div>
                    </div>

                    <div class="space-y-1">
                        <div class="text-sm font-bold text-slate-200">
                            Akses terbatas. Tanggung jawab tanpa batas.
                        </div>
                        <p class="text-xs text-slate-400">
                            Hanya untuk administrator KirimCepat yang terdaftar.
                        </p>
                    </div>
                </div>
            </div>

            <div class="text-xs text-slate-500 mt-10">
                © 2026 KirimCepat · Jawa Timur
            </div>
        </div>

        {{-- Sisi Kanan: Form Login Administrator --}}
        <div class="lg:w-1/2 p-8 lg:p-14 flex flex-col justify-between bg-white">
            {{-- Top Link Navigasi --}}
            <div class="flex items-center justify-between gap-3 text-xs font-bold mb-8">
                <a href="{{ route('home') }}" class="px-3.5 py-2 rounded-xl bg-[#FFF4ED] text-[#F26722] border border-orange-200 hover:bg-[#F26722] hover:text-white hover:border-[#F26722] transition inline-flex items-center gap-1.5 shadow-2xs">
                    ← Kembali ke beranda
                </a>
                <a href="{{ route('login') }}" class="px-3.5 py-2 rounded-xl bg-slate-100 text-[#131B1E] border border-slate-200 hover:bg-[#F26722] hover:text-white hover:border-[#F26722] transition inline-flex items-center gap-1.5 shadow-2xs">
                    Masuk sebagai pelanggan →
                </a>
            </div>

            <div class="max-w-md w-full mx-auto my-auto">
                {{-- Judul Halaman --}}
                <div class="mb-8">
                    <span class="inline-block text-xs font-extrabold uppercase tracking-widest text-[#F26722] mb-2">
                        AKSES ADMINISTRATOR
                    </span>
                    <h2 class="text-2xl lg:text-3xl font-extrabold text-[#131B1E] mb-2 tracking-tight">
                        Masuk ke pusat kendali.
                    </h2>
                    <p class="text-sm text-slate-500">
                        Gunakan akun admin yang sudah terdaftar.
                    </p>
                </div>

                @if ($errors->any())
                    <div class="mb-5 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm font-medium">
                        {{ $errors->first() }}
                    </div>
                @endif

                {{-- Form Login Admin --}}
                <form method="POST" action="{{ route('admin.login') }}" class="space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Email admin
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', 'admin@kirimcepat.id') }}" required autofocus
                            placeholder="admin@kirimcepat.id"
                            class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                    </div>

                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Kata sandi
                        </label>
                        <div class="relative">
                            <input type="password" id="password" name="password" required
                                placeholder="Masukkan kata sandi admin"
                                class="w-full px-4 py-3 pr-11 rounded-2xl border border-slate-200 bg-white text-slate-900 text-sm focus:outline-none focus:ring-2 focus:ring-[#F26722] focus:border-transparent transition">
                            <button type="button" onclick="togglePasswordVisibility('password', this)" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-xs pt-1">
                        <label class="flex items-center gap-2 cursor-pointer text-slate-600 font-medium">
                            <input type="checkbox" name="remember" class="w-4 h-4 rounded text-[#F26722] border-slate-300 focus:ring-[#F26722]">
                            <span>Ingat perangkat ini</span>
                        </label>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3.5 px-6 rounded-2xl bg-[#F26722] hover:bg-[#DC530F] text-white font-bold text-sm shadow-sm hover:shadow-md transition flex items-center justify-center gap-2">
                            <span>Masuk ke dashboard admin</span>
                            <span>→</span>
                        </button>
                    </div>
                </form>

                <div class="text-center text-xs text-slate-500 mt-6">
                    Kesulitan mengakses akun? 
                    <a href="mailto:superadmin@kirimcepat.id" class="font-bold text-[#F26722] hover:underline">
                        Hubungi pengelola
                    </a>
                </div>
            </div>

            <div class="text-center text-xs text-slate-400 mt-8">
                Akses dan sesi disesuaikan dengan peran administrator.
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
