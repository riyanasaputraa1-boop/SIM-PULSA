<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2.5 bg-brand-magenta/20 rounded-xl">
                <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Dashboard Admin</h2>
                <p class="text-sm text-white">Selamat datang, {{ Auth::user()->name }}! 👋</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Statistik Cards --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 mb-8">

                {{-- Total Penjualan --}}
                <div class="group relative overflow-hidden bg-white/10 rounded-2xl shadow-lg shadow-brand-blue-500/20 hover:shadow-xl hover:shadow-brand-blue-500/30 transition-all duration-300 hover:-translate-y-1 border border-brand-blue-400/20">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-brand-magenta/10 rounded-full blur-xl"></div>
                    <div class="absolute bottom-0 left-0 -mb-8 -ml-8 w-32 h-32 bg-brand-magenta/5 rounded-full blur-2xl"></div>
                    <div class="relative p-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white/10/10 rounded-xl backdrop-blur-md shadow-lg">
                                <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-brand-magenta bg-brand-magenta/10 px-2.5 py-1 rounded-full">Revenue</span>
                        </div>
                        <p class="text-white text-sm font-medium">Total Penjualan</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</p>
                    </div>
                </div>

                {{-- Produk Aktif --}}
                <div class="group relative overflow-hidden bg-white/10 rounded-2xl shadow-lg shadow-brand-magenta/20 hover:shadow-xl hover:shadow-brand-magenta/30 transition-all duration-300 hover:-translate-y-1 border border-brand-mint-400/20">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-white/10/10 rounded-full blur-xl"></div>
                    <div class="absolute bottom-0 left-0 -mb-8 -ml-8 w-32 h-32 bg-white/10/5 rounded-full blur-2xl"></div>
                    <div class="relative p-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white/10/15 rounded-xl backdrop-blur-md shadow-lg">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white/80 bg-white/10/10 px-2.5 py-1 rounded-full">Produk</span>
                        </div>
                        <p class="text-white/80 text-sm font-medium">Produk Aktif</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $activeProducts }}</p>
                    </div>
                </div>

                {{-- Transaksi Sukses --}}
                <div class="group relative overflow-hidden bg-white/10 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-white/20 backdrop-blur-md shadow-lg">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-xl"></div>
                    <div class="relative p-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-emerald-500/15 rounded-xl">
                                <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-full">Sukses</span>
                        </div>
                        <p class="text-white text-sm font-medium">Transaksi Sukses</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $successTransactions }}</p>
                    </div>
                </div>

                {{-- Total Transaksi --}}
                <div class="group relative overflow-hidden bg-white/10 rounded-2xl shadow-lg hover:shadow-xl transition-all duration-300 hover:-translate-y-1 border border-white/20 backdrop-blur-md shadow-lg">
                    <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-brand-blue-400/10 rounded-full blur-xl"></div>
                    <div class="relative p-5 sm:p-6">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-brand-neon/20 rounded-xl">
                                <svg class="w-6 h-6 text-brand-blue-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <span class="text-xs font-semibold text-white bg-brand-neon/15 px-2.5 py-1 rounded-full">Semua</span>
                        </div>
                        <p class="text-white text-sm font-medium">Total Transaksi</p>
                        <p class="text-2xl sm:text-3xl font-extrabold text-white mt-1">{{ $totalTransactions }}</p>
                    </div>
                </div>

            </div>

            {{-- Status Bar --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-5 sm:p-6 mb-8">
                <h3 class="text-sm font-semibold text-white mb-4">Ringkasan Status Transaksi</h3>
                <div class="flex flex-col sm:flex-row gap-4">
                    @php
                        $total = max($totalTransactions, 1);
                        $successPct = round(($successTransactions / $total) * 100);
                        $pendingPct = round(($pendingTransactions / $total) * 100);
                        $failedPct = round(($failedTransactions / $total) * 100);
                    @endphp
                    <div class="flex-1">
                        <div class="w-full bg-brand-magenta/60 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-brand-mint-400 to-brand-mint-500 transition-all duration-500 shadow-sm shadow-brand-magenta/30" style="width: {{ $successPct }}%"></div>
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="w-3 h-3 rounded-full bg-brand-magenta"></span>
                            <span class="text-sm text-white">Sukses: <strong class="text-white">{{ $successTransactions }}</strong> ({{ $successPct }}%)</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="w-full bg-brand-magenta/60 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-amber-400 to-amber-500 transition-all duration-500 shadow-sm shadow-amber-500/30" style="width: {{ $pendingPct }}%"></div>
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="w-3 h-3 rounded-full bg-amber-500"></span>
                            <span class="text-sm text-white">Pending: <strong class="text-white">{{ $pendingTransactions }}</strong> ({{ $pendingPct }}%)</span>
                        </div>
                    </div>
                    <div class="flex-1">
                        <div class="w-full bg-brand-magenta/60 rounded-full h-3 overflow-hidden">
                            <div class="h-full rounded-full bg-gradient-to-r from-red-400 to-red-500 transition-all duration-500 shadow-sm shadow-red-500/30" style="width: {{ $failedPct }}%"></div>
                        </div>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="w-3 h-3 rounded-full bg-red-500"></span>
                            <span class="text-sm text-white">Gagal: <strong class="text-white">{{ $failedTransactions }}</strong> ({{ $failedPct }}%)</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Transaksi Terbaru --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 overflow-hidden mb-6">
                <div class="p-5 sm:p-6 border-b border-brand-blue-700/40">
                    <div class="flex items-center justify-between">
                        <h3 class="text-lg font-bold text-white">Transaksi Terbaru</h3>
                        <span class="text-xs font-semibold text-brand-magenta bg-brand-magenta/10 px-3 py-1.5 rounded-full">5 Terakhir</span>
                    </div>
                </div>

                {{-- Desktop Table --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-brand-blue-700/30">
                                <th class="py-3.5 px-6 font-semibold text-white text-xs uppercase tracking-wider">User</th>
                                <th class="py-3.5 px-6 font-semibold text-white text-xs uppercase tracking-wider">Produk</th>
                                <th class="py-3.5 px-6 font-semibold text-white text-xs uppercase tracking-wider">No. HP</th>
                                <th class="py-3.5 px-6 font-semibold text-white text-xs uppercase tracking-wider">Total</th>
                                <th class="py-3.5 px-6 font-semibold text-white text-xs uppercase tracking-wider">Status</th>
                                <th class="py-3.5 px-6 font-semibold text-white text-xs uppercase tracking-wider">Waktu</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-blue-700/20">
                            @forelse($recentTransactions as $trx)
                                <tr class="hover:bg-brand-blue-700/20 transition-colors">
                                    <td class="py-3.5 px-6 font-medium text-white">{{ $trx->user->name ?? '-' }}</td>
                                    <td class="py-3.5 px-6 text-white">{{ $trx->product->name ?? '-' }}</td>
                                    <td class="py-3.5 px-6 text-white font-mono text-xs">{{ $trx->customer_phone }}</td>
                                    <td class="py-3.5 px-6 font-bold text-brand-magenta">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                                    <td class="py-3.5 px-6">
                                        @if($trx->status === 'success')
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500 text-white">Sukses</span>
                                        @elseif($trx->status === 'pending')
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500 text-white">Pending</span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-white">Gagal</span>
                                        @endif
                                    </td>
                                    <td class="py-3.5 px-6 text-gray-300 text-xs">{{ $trx->created_at->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-16 text-center">
                                        <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-brand-blue-600/30">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>
                                        <p class="font-bold text-white text-lg">Belum ada transaksi</p>
                                        <p class="text-sm text-white mt-1">Transaksi akan muncul di sini setelah ada pembelian.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="sm:hidden divide-y divide-brand-blue-700/20">
                    @forelse($recentTransactions as $trx)
                        <div class="p-4 hover:bg-brand-blue-700/20 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <p class="font-semibold text-white">{{ $trx->user->name ?? '-' }}</p>
                                <div class="flex items-center">
                                    @if($trx->status === 'success')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-green-500 text-white">Sukses</span>
                                    @elseif($trx->status === 'pending')
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-yellow-500 text-white">Pending</span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-500 text-white">Gagal</span>
                                    @endif
                                </div>
                            </div>
                            <p class="text-sm text-white">{{ $trx->product->name ?? '-' }}</p>
                            <div class="flex items-center justify-between mt-2">
                                <p class="text-sm text-gray-300 font-mono">{{ $trx->customer_phone }}</p>
                                <p class="font-bold text-brand-magenta">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</p>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-1.5">{{ $trx->created_at->diffForHumans() }}</p>
                        </div>
                    @empty
                        <div class="py-12 text-center px-4">
                            <div class="w-14 h-14 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-3 border border-brand-blue-600/30">
                                <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <p class="font-bold text-white text-base">Belum ada transaksi</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
