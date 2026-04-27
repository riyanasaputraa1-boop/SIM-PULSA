<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SIM-Pulsa') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            [x-cloak] { display: none !important; }
            .sidebar-scrollbar::-webkit-scrollbar { width: 4px; }
            .sidebar-scrollbar::-webkit-scrollbar-track { background: transparent; }
            .sidebar-scrollbar::-webkit-scrollbar-thumb { background: rgba(255,255,255,0.1); border-radius: 4px; }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-brand-neon lg:pb-8" style="padding-bottom: 7rem;">

            {{-- Sidebar (Desktop Only) --}}
            <aside class="hidden lg:flex fixed inset-y-0 left-0 z-50 w-64 bg-brand-magenta border-r border-[#535353] flex-col">

                {{-- Logo --}}
                <div class="flex items-center justify-between h-16 px-5 border-b border-[#535353] shrink-0">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5">
                        <div class="w-9 h-9 bg-[#6E3667] rounded-xl flex items-center justify-center shadow-lg shadow-black/20">
                            <svg class="w-5 h-5 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <span class="text-brand-neon font-extrabold text-lg tracking-tight">SIM<span class="text-brand-neon">Pulsa</span></span>
                        </div>
                    </a>
                </div>

                {{-- Role Badge --}}
                <div class="px-5 py-3 border-b border-[#535353] shrink-0">
                    @if(Auth::user()->isAdmin())
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-brand-neon border border-brand-neon/50 rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                            </svg>
                            ADMIN PANEL
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-bold text-white bg-[#535353] border border-[#404040] rounded-lg">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                            </svg>
                            PEMBELI
                        </span>
                    @endif
                </div>

                {{-- Navigation Menu --}}
                <nav class="flex-1 px-3 py-4 space-y-1 overflow-y-auto sidebar-scrollbar">

                    <p class="px-3 mb-2 text-[10px] font-bold text-brand-neon/80 uppercase tracking-widest">Menu Utama</p>

                    @if(Auth::user()->isAdmin())
                        {{-- Admin Menu --}}
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('dashboard') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('dashboard') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                                </svg>
                            </div>
                            Dashboard
                        </a>

                        <a href="{{ route('admin.providers.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('admin.providers.*') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('admin.providers.*') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            Provider
                        </a>

                        <a href="{{ route('admin.products.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('admin.products.*') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            Produk
                        </a>

                        <a href="{{ route('admin.customers.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('admin.customers.*') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('admin.customers.*') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                                </svg>
                            </div>
                            Pelanggan
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('transactions.*') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('transactions.*') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            Semua Transaksi
                        </a>

                    @else
                        {{-- User Menu --}}
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('dashboard') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('dashboard') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                                </svg>
                            </div>
                            Katalog Beli
                        </a>

                        <a href="{{ route('transactions.index') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('transactions.*') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('transactions.*') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            Riwayat Pembelianku
                        </a>
                    @endif

                    {{-- Divider --}}
                    <div class="pt-4 mt-4 border-t border-[#535353]">
                        <p class="px-3 mb-2 text-[10px] font-bold text-brand-neon/80 uppercase tracking-widest">Akun</p>

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium transition-all duration-200
                                  {{ request()->routeIs('profile.*') ? 'bg-white/10 text-brand-neon shadow-sm' : 'text-brand-neon hover:text-brand-neon hover:bg-[#404040]' }}">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center shrink-0
                                        {{ request()->routeIs('profile.*') ? 'bg-white/10 text-brand-magenta' : 'bg-[#535353]' }}">
                                <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.066 2.573c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.573 1.066c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.066-2.573c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            Pengaturan Profil
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full flex items-center gap-3 px-3 py-2.5 rounded-xl text-sm font-medium text-brand-neon hover:text-brand-neon hover:bg-[#404040] transition-all duration-200">
                                <div class="w-8 h-8 rounded-lg bg-[#535353] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                    </svg>
                                </div>
                                Keluar
                            </button>
                        </form>
                    </div>
                </nav>

                {{-- User Info Footer --}}
                <div class="shrink-0 p-4 border-t border-[#535353]">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-white/10 rounded-xl flex items-center justify-center shrink-0">
                            <span class="text-brand-magenta font-bold text-sm">{{ strtoupper(substr(Auth::user()->name, 0, 2)) }}</span>
                        </div>
                        <div class="min-w-0">
                            <p class="text-brand-neon font-semibold text-sm truncate">{{ Auth::user()->name }}</p>
                            <p class="text-brand-neon/80 text-xs truncate">{{ Auth::user()->email }}</p>
                        </div>
                    </div>
                </div>
            </aside>

            {{-- Main Content Area --}}
            <div class="lg:ml-64 min-h-screen flex flex-col">

                {{-- Top Bar --}}
                <header class="sticky top-0 z-30 min-h-[4rem] py-2 text-white shadow-sm backdrop-blur-xl border-b flex items-center justify-between px-4 sm:px-6 lg:px-8" style="background-color: rgba(45,45,45,0.95); border-color: #535353;">
                    
                    {{-- Logo for Mobile --}}
                    <div class="lg:hidden flex items-center gap-2 mr-3 shrink-0">
                        <span class="text-white font-extrabold text-xl tracking-tight">SIM<span class="text-brand-magenta">Pulsa</span></span>
                    </div>

                    <div class="flex-1"></div>

                    {{-- Quick user info & Logout (Both Desktop & Mobile) --}}
                    <div class="flex items-center gap-3 ml-3 shrink-0">
                        <a href="{{ route('profile.edit') }}" class="hidden lg:flex items-center gap-3 hover:opacity-80 transition-opacity">
                            <span class="text-sm text-brand-neon font-medium">{{ Auth::user()->name }}</span>
                            <div class="w-8 h-8 bg-brand-magenta/20 rounded-lg flex items-center justify-center border border-brand-magenta/30">
                                <span class="text-brand-magenta font-bold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                            </div>
                        </a>
                        <a href="{{ route('profile.edit') }}" class="lg:hidden w-8 h-8 bg-brand-magenta/20 rounded-lg flex items-center justify-center border border-brand-magenta/30 hover:opacity-80 transition-opacity">
                            <span class="text-brand-magenta font-bold text-xs">{{ strtoupper(substr(Auth::user()->name, 0, 1)) }}</span>
                        </a>
                        <form method="POST" action="{{ route('logout') }}" class="m-0 flex items-center">
                            @csrf
                            <button type="submit" class="px-3 py-1.5 bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded-lg text-xs font-bold transition-colors border border-red-500/30" title="Keluar">
                                LOGOUT
                            </button>
                        </form>
                    </div>
                </header>

                {{-- Page Header --}}
                @isset($header)
                    <div class="border-b" style="background-color: rgba(255,255,255,0.02); border-color: #535353; margin-top: -1px;">
                        <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                            {{ $header }}
                        </div>
                    </div>
                @endisset

                {{-- Sticky Page Header --}}
                @isset($stickyHeader)
                    <div class="sticky border-b backdrop-blur-xl" style="z-index: 20; top: 4rem; background-color: rgba(45,45,45,0.95); border-color: #535353; margin-top: -1px;">
                        <div class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4">
                            {{ $stickyHeader }}
                        </div>
                    </div>
                @endisset

                <!-- Page Content -->
                <main class="flex-1">
                    {{ $slot }}
                </main>
            </div>

            {{-- Mobile Bottom Navigation --}}
            <nav class="lg:hidden fixed bottom-0 left-0 right-0 z-50 shadow-lg" style="background-color: #2d2d2d; border-top: 1px solid #535353;">
                <div class="flex items-center justify-around h-16 px-1 sm:px-2">
                    @if(Auth::user()->isAdmin())
                        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('dashboard') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                            </svg>
                            <span class="text-[10px] font-medium leading-none">Home</span>
                        </a>
                        <a href="{{ route('admin.providers.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('admin.providers.*') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                            <span class="text-[10px] font-medium leading-none">Provider</span>
                        </a>
                        <a href="{{ route('admin.products.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('admin.products.*') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                            <span class="text-[10px] font-medium leading-none">Produk</span>
                        </a>
                        <a href="{{ route('admin.customers.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('admin.customers.*') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z" />
                            </svg>
                            <span class="text-[10px] font-medium leading-none">User</span>
                        </a>
                        <a href="{{ route('transactions.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('transactions.*') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span class="text-[10px] font-medium leading-none">History</span>
                        </a>
                    @else
                        <a href="{{ route('dashboard') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('dashboard') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                            </svg>
                            <span class="text-xs font-medium leading-none">Katalog</span>
                        </a>
                        <a href="{{ route('transactions.index') }}" class="flex flex-col items-center justify-center w-full h-full space-y-1 {{ request()->routeIs('transactions.*') ? 'text-brand-magenta' : 'text-brand-neon/60 hover:text-brand-neon' }}">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                            </svg>
                            <span class="text-xs font-medium leading-none">Riwayat</span>
                        </a>
                    @endif
                </div>
            </nav>
        </div>

        <!-- SweetAlert2 -->
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <script>
            const Toast = Swal.mixin({
                toast: true,
                position: 'top-end',
                showConfirmButton: false,
                timer: 3000,
                timerProgressBar: true,
                didOpen: (toast) => {
                    toast.addEventListener('mouseenter', Swal.stopTimer)
                    toast.addEventListener('mouseleave', Swal.resumeTimer)
                }
            });

            @if(session('success'))
                Toast.fire({
                    icon: 'success',
                    title: "{{ session('success') }}"
                });
            @endif

            @if(session('error'))
                Toast.fire({
                    icon: 'error',
                    title: "{{ session('error') }}"
                });
            @endif

            function confirmDelete(title, text, formId) {
                Swal.fire({
                    title: title || 'Apakah Anda yakin?',
                    text: text || "Data yang dihapus tidak dapat dikembalikan!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444', 
                    cancelButtonColor: '#3b82f6', 
                    confirmButtonText: 'Ya, hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        document.getElementById(formId).submit();
                    }
                });
            }
        </script>
        @stack('scripts')
    </body>
</html>
