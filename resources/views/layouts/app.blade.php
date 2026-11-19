<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KirimCepat - Dashboard Pelanggan' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F8FAFC] text-[#131B1E] min-h-screen flex selection:bg-[#F26722] selection:text-white">

    {{-- Sidebar Pelanggan --}}
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0 hidden md:flex min-h-screen p-5">
        <div>
            {{-- Logo --}}
            <div class="px-2 py-3 mb-6">
                <x-logo href="{{ route('customer.dashboard') }}" />
            </div>

            <div class="px-3 mb-3 text-xs font-bold text-slate-400 tracking-wider">
                AREA PELANGGAN
            </div>

            <nav class="space-y-1.5">
                <a href="{{ route('customer.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('customer.dashboard') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('customer.shipments.create') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('customer.shipments.create') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    <span>Buat pengiriman</span>
                </a>

                <a href="{{ route('customer.shipments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('customer.shipments.index') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    <span>Riwayat pengiriman</span>
                </a>

                <a href="{{ route('tracking.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('tracking.*') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    <span>Lacak paket</span>
                </a>
            </nav>

            {{-- Box Bantuan --}}
            <div class="mt-10 p-4 rounded-2xl bg-orange-50/60 border border-orange-100 text-xs">
                <div class="w-7 h-7 rounded-full bg-white text-[#F26722] flex items-center justify-center font-bold mb-2 shadow-xs">?</div>
                <div class="font-bold text-slate-800 mb-1">Butuh bantuan?</div>
                <p class="text-slate-500 mb-2">Tim kami siap membantu pengirimanmu.</p>
                <a href="https://wa.me/628123456789" target="_blank" class="font-semibold text-[#F26722] hover:underline inline-flex items-center gap-1">
                    Hubungi kami →
                </a>
            </div>
        </div>

        {{-- Logout --}}
        <div class="pt-4 border-t border-slate-100">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-medium text-slate-500 hover:text-rose-600 hover:bg-rose-50 transition">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path></svg>
                    <span>Keluar akun</span>
                </button>
            </form>
            <div class="text-[11px] text-slate-400 mt-3 px-3.5">
                © {{ date('Y') }} KirimCepat
            </div>
        </div>
    </aside>

    {{-- Main Content Container --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        {{-- Header Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <div class="md:hidden">
                    <x-logo size="sm" />
                </div>
                <div class="text-xs font-semibold text-slate-400 hidden sm:block">
                    Workspace / <span class="text-slate-700">Pelanggan</span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                    Jawa Timur
                </span>

                <div class="flex items-center gap-3 pl-3 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-[#FFF4ED] text-[#F26722] font-bold text-sm flex items-center justify-center shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-bold text-slate-800">{{ auth()->user()->name ?? 'Pelanggan' }}</div>
                        <div class="text-slate-400">Akun pelanggan</div>
                    </div>
                </div>
            </div>
        </header>

        {{-- Page Body --}}
        <main class="flex-1 p-6 lg:p-8 max-w-7xl w-full mx-auto">
            {{ $slot }}
        </main>

        {{-- Footer --}}
        <footer class="px-8 py-4 border-t border-slate-200/60 bg-white text-xs text-slate-400 flex flex-col sm:flex-row justify-between items-center gap-2">
            <div>KirimCepat · Ekspedisi andalan Jawa Timur</div>
            <div>Sistem Pengiriman Terpercaya</div>
        </footer>
    </div>

</body>
</html>

