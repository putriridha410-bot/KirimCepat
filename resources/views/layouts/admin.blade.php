<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'KirimCepat - Pusat Kendali Admin' }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#F8FAFC] text-[#131B1E] min-h-screen flex selection:bg-[#F26722] selection:text-white">

    {{-- Sidebar Admin --}}
    <aside class="w-64 bg-white border-r border-slate-200 flex flex-col justify-between shrink-0 hidden md:flex min-h-screen p-5">
        <div>
            {{-- Logo --}}
            <div class="px-2 py-3 mb-6">
                <x-logo href="{{ route('admin.dashboard') }}" />
            </div>

            <div class="px-3 mb-3 text-xs font-bold text-slate-400 tracking-wider">
                AREA ADMIN
            </div>

            <nav class="space-y-1.5">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"></path></svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.shipments.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.shipments.*') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path></svg>
                    <span>Semua pengiriman</span>
                </a>

                <a href="{{ route('admin.reports.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.reports.*') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                    <span>Laporan</span>
                </a>

                <a href="{{ route('admin.couriers.index') }}" class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm font-semibold transition {{ request()->routeIs('admin.couriers.*') ? 'bg-[#FFF4ED] text-[#F26722]' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span>Manajemen kurir</span>
                </a>
            </nav>

            {{-- Info Card Pusat Operasional --}}
            <div class="mt-10 p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs">
                <div class="w-7 h-7 rounded-full bg-[#131B1E] text-white flex items-center justify-center font-bold mb-2">?</div>
                <div class="font-bold text-slate-800 mb-1">Pusat operasional</div>
                <p class="text-slate-500 mb-2">Pantau seluruh pengiriman di Jawa Timur.</p>
                <span class="font-semibold text-slate-800 inline-flex items-center gap-1">
                    Panduan admin →
                </span>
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

    {{-- Main Container --}}
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        {{-- Header Topbar Admin --}}
        <header class="h-16 bg-white border-b border-slate-200 px-6 flex items-center justify-between sticky top-0 z-20">
            <div class="flex items-center gap-3">
                <div class="md:hidden">
                    <x-logo size="sm" />
                </div>
                <div class="text-xs font-semibold text-slate-400 hidden sm:block">
                    Workspace / <span class="text-slate-700">Admin</span>
                </div>
            </div>

            <div class="flex items-center gap-4">
                <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                    Jawa Timur
                </span>

                <div class="flex items-center gap-3 pl-3 border-l border-slate-200">
                    <div class="w-8 h-8 rounded-full bg-[#131B1E] text-white font-bold text-sm flex items-center justify-center shrink-0">
                        A
                    </div>
                    <div class="hidden sm:block text-left text-xs">
                        <div class="font-bold text-slate-800">{{ auth()->user()->name ?? 'Admin Operasional' }}</div>
                        <div class="text-slate-400">Administrator</div>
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
            <div>KirimCepat · Pusat kendali operasional Jawa Timur</div>
            <div>Data kontrol sistem internal</div>
        </footer>
    </div>

</body>
</html>

