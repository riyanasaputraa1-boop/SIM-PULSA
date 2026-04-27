<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-brand-magenta/20 rounded-xl">
                    <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-white leading-tight">
                        {{ $isAdmin ? 'Laporan Semua Transaksi' : 'Riwayat Transaksi' }}
                    </h2>
                    <p class="text-sm text-white">Total: {{ $transactions->total() }} transaksi</p>
                </div>
            </div>
            @unless($isAdmin)
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-brand-magenta/25">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                    </svg>
                    Beli Lagi
                </a>
            @endunless
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Admin Stats Cards --}}
            @if($isAdmin && $stats)
                <div class="grid grid-cols-2 sm:grid-cols-4 gap-3 sm:gap-4 mb-6">
                    <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-xl border border-brand-blue-700/40 p-4">
                        <p class="text-xs text-gray-300 font-medium">Total Transaksi</p>
                        <p class="text-2xl font-extrabold text-white mt-1">{{ $stats['total'] }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-xl border border-brand-blue-700/40 p-4">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-brand-mint-400"></span>
                            <p class="text-xs text-gray-300 font-medium">Sukses</p>
                        </div>
                        <p class="text-2xl font-extrabold text-brand-magenta">{{ $stats['success'] }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-xl border border-brand-blue-700/40 p-4">
                        <div class="flex items-center gap-1.5 mb-1">
                            <span class="w-2 h-2 rounded-full bg-amber-400"></span>
                            <p class="text-xs text-gray-300 font-medium">Pending</p>
                        </div>
                        <p class="text-2xl font-extrabold text-amber-400">{{ $stats['pending'] }}</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-xl border border-brand-blue-700/40 p-4">
                        <p class="text-xs text-gray-300 font-medium">Revenue (Sukses)</p>
                        <p class="text-lg sm:text-xl font-extrabold text-brand-magenta mt-1">Rp {{ number_format($stats['revenue'], 0, ',', '.') }}</p>
                    </div>
                </div>
            @endif

            {{-- Filters --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-4 sm:p-5 mb-6">
                <form action="{{ route('transactions.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    @if($isAdmin)
                        {{-- Search (Admin) --}}
                        <div class="relative flex-1">
                            <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                            </svg>
                            <input type="text" name="search" value="{{ request('search') }}"
                                   class="w-full pl-10 pr-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 text-sm transition-all"
                                   placeholder="Cari user, produk, no HP...">
                        </div>
                    @endif

                    {{-- Status Filter --}}
                    <select name="status"
                            class="px-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white text-sm focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all">
                        <option value="">Semua Status</option>
                        <option value="success" {{ request('status') === 'success' ? 'selected' : '' }}>✓ Sukses</option>
                        <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="failed" {{ request('status') === 'failed' ? 'selected' : '' }}>✗ Gagal</option>
                    </select>

                    @if($isAdmin)
                        <style>
                            .date-placeholder-white::placeholder {
                                color: #ffffff !important;
                                opacity: 1 !important;
                                font-weight: 500 !important;
                            }
                        </style>
                        {{-- Date Filters (Admin) --}}
                        <input type="{{ request('date') ? 'date' : 'text' }}" name="date" value="{{ request('date') }}"
                               placeholder="Pilih Tanggal..."
                               onfocus="(this.type='date')"
                               onblur="if(!this.value) this.type='text'"
                               class="date-placeholder-white px-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white text-sm focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all w-full sm:w-auto"
                               style="color-scheme: dark;"
                               title="Filter Tanggal">
                    @endif

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-5 py-2.5 bg-brand-neon hover:bg-brand-blue-400 text-white font-semibold text-sm rounded-xl transition-all">
                            Filter
                        </button>
                        @if(request()->hasAny(['search', 'status', 'date']))
                            <a href="{{ route('transactions.index') }}"
                               class="px-4 py-2.5 text-white hover:text-white border border-white/20 hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-xl text-sm font-medium transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Table --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 overflow-hidden">
                {{-- Desktop Table --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-brand-blue-700/30">
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">ID</th>
                                @if($isAdmin)
                                    <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Pembeli</th>
                                @endif
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Produk</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Provider</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">No. HP</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Total</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Status</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Waktu</th>
                                <th class="text-right py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-blue-700/20">
                            @forelse($transactions as $trx)
                                <tr class="hover:bg-brand-blue-700/20 transition-colors">
                                    <td class="py-4 px-6 text-gray-300 font-mono text-xs">#{{ str_pad($trx->id, 6, '0', STR_PAD_LEFT) }}</td>
                                    @if($isAdmin)
                                        <td class="py-4 px-6">
                                            <div class="flex items-center gap-2">
                                                <div class="w-7 h-7 bg-brand-neon/30 rounded-full flex items-center justify-center shrink-0">
                                                    <span class="text-brand-magenta font-bold text-xs">{{ strtoupper(substr($trx->user->name ?? '?', 0, 1)) }}</span>
                                                </div>
                                                <span class="text-white font-medium text-sm">{{ $trx->user->name ?? '-' }}</span>
                                            </div>
                                        </td>
                                    @endif
                                    <td class="py-4 px-6 font-semibold text-white">{{ $trx->product->name ?? '-' }}</td>
                                    <td class="py-4 px-6 text-white">{{ $trx->product->provider->name ?? '-' }}</td>
                                    <td class="py-4 px-6 text-white font-mono text-xs">{{ $trx->customer_phone }}</td>
                                    <td class="py-4 px-6 font-bold text-brand-magenta">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6">
                                        @if($trx->status === 'success')
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500 text-white">Sukses</span>
                                        @elseif($trx->status === 'pending')
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-yellow-500 text-white">Pending</span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-white">Gagal</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-gray-300 text-xs">{{ $trx->created_at->format('d M Y, H:i') }}</td>
                                    <td class="py-4 px-6 text-right">
                                        <div class="flex items-center justify-end gap-1.5">
                                            @if($isAdmin && $trx->status === 'pending')
                                                <form action="{{ route('transactions.updateStatus', $trx) }}" method="POST" onsubmit="return confirm('Konfirmasi sukses transaksi ini?')">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="success">
                                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-white rounded-lg transition-colors border border-green-500/30 shadow-sm" title="Proses Sukses">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" /></svg>
                                                        <span class="hidden xl:inline">Sukses</span>
                                                    </button>
                                                </form>
                                                <form action="{{ route('transactions.updateStatus', $trx) }}" method="POST" onsubmit="return confirm('Tandai transaksi ini sebagai gagal?')">
                                                    @csrf @method('PATCH')
                                                    <input type="hidden" name="status" value="failed">
                                                    <button type="submit" class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition-colors border border-red-500/30 shadow-sm" title="Tandai Gagal">
                                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" /></svg>
                                                        <span class="hidden xl:inline">Gagal</span>
                                                    </button>
                                                </form>
                                            @endif
                                            <a href="{{ route('transactions.show', $trx) }}"
                                               class="inline-flex items-center gap-1 px-2.5 py-1.5 text-xs font-medium text-white hover:text-brand-magenta hover:bg-white/10 border border-white/10 rounded-lg transition-all shadow-sm" title="Detail">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                                </svg>
                                                <span class="hidden xl:inline">Detail</span>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="{{ $isAdmin ? 9 : 8 }}" class="py-16 text-center">
                                        <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-brand-blue-600/30">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                            </svg>
                                        </div>
                                        <p class="font-bold text-white text-lg">
                                            {{ request()->hasAny(['search', 'status', 'date']) ? 'Tidak ada transaksi yang cocok' : 'Belum ada transaksi' }}
                                        </p>
                                        @unless($isAdmin)
                                            <a href="{{ route('dashboard') }}" class="inline-flex items-center gap-2 mt-4 px-5 py-2.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all">
                                                Lihat Katalog
                                            </a>
                                        @endunless
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="sm:hidden divide-y divide-brand-blue-700/20">
                    @forelse($transactions as $trx)
                        <div class="block p-4 hover:bg-brand-blue-700/20 transition-colors">
                            <div class="flex items-center justify-between mb-2">
                                <div>
                                    <p class="font-semibold text-white">{{ $trx->product->name ?? '-' }}</p>
                                    @if($isAdmin)
                                        <p class="text-[10px] text-gray-300 mt-0.5">oleh: {{ $trx->user->name ?? '-' }}</p>
                                    @endif
                                </div>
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
                            <div class="flex items-center justify-between mt-2">
                                <div>
                                    <p class="text-xs text-gray-200">{{ $trx->product->provider->name ?? '-' }} • {{ $trx->customer_phone }}</p>
                                    <p class="text-[10px] text-gray-300 mt-0.5">{{ $trx->created_at->format('d M Y, H:i') }}</p>
                                </div>
                                <p class="font-bold text-brand-magenta">Rp {{ number_format($trx->total_price, 0, ',', '.') }}</p>
                            </div>
                            
                            {{-- Action buttons --}}
                            <div class="mt-3 pt-3 border-t border-white/10 flex items-center justify-end gap-2">
                                @if($isAdmin && $trx->status === 'pending')
                                    <form action="{{ route('transactions.updateStatus', $trx) }}" method="POST" onsubmit="return confirm('Konfirmasi sukses transaksi ini?')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="success">
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-[10px] font-bold bg-green-500/20 text-green-400 hover:bg-green-500 hover:text-white rounded-lg transition-colors border border-green-500/30">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                                            SUKSES
                                        </button>
                                    </form>
                                    <form action="{{ route('transactions.updateStatus', $trx) }}" method="POST" onsubmit="return confirm('Tandai transaksi ini sebagai gagal?')">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status" value="failed">
                                        <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 text-[10px] font-bold bg-red-500/20 text-red-400 hover:bg-red-500 hover:text-white rounded-lg transition-colors border border-red-500/30">
                                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" /></svg>
                                            GAGAL
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('transactions.show', $trx) }}" class="inline-flex items-center gap-1 px-3 py-1.5 text-[10px] font-bold text-white bg-white/10 hover:bg-white/20 rounded-lg transition-colors border border-white/10">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" /></svg>
                                    DETAIL
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center px-4">
                            <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-3 border border-brand-blue-600/30">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                                </svg>
                            </div>
                            <p class="font-bold text-white text-base">Tidak ada transaksi</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($transactions->hasPages())
                    <div class="p-4 sm:p-5 border-t border-brand-blue-700/30">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
