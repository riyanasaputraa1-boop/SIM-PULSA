<x-app-layout>
    <x-slot name="stickyHeader">
        <div class="flex items-center gap-3">
            <a href="{{ route('transactions.index') }}" class="p-2 text-white hover:text-white hover:bg-white/10 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Detail Transaksi</h2>
                <p class="text-sm text-white">ID: #{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Flash Message --}}
            @if(session('success'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-6 p-4 bg-brand-magenta/15 border border-brand-magenta/30 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-brand-magenta shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-brand-mint-300 text-sm font-medium">{{ session('success') }}</p>
                </div>
            @endif

            {{-- Status Badge --}}
            <div class="flex justify-center mb-6">
                @if($transaction->status === 'success')
                    <div class="flex items-center gap-3 px-6 py-3 bg-brand-magenta/15 border border-brand-magenta/30 rounded-2xl">
                        <div class="w-10 h-10 bg-brand-magenta/20 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-brand-magenta font-bold">Transaksi Sukses</p>
                            <p class="text-brand-mint-300/70 text-xs">Pembelian telah berhasil diproses</p>
                        </div>
                    </div>
                @elseif($transaction->status === 'pending')
                    <div class="flex items-center gap-3 px-6 py-3 bg-amber-500/15 border border-amber-500/30 rounded-2xl">
                        <div class="w-10 h-10 bg-amber-500/20 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-amber-400 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-amber-400 font-bold">Menunggu Proses</p>
                            <p class="text-amber-300/70 text-xs">Transaksi sedang diproses</p>
                        </div>
                    </div>
                @else
                    <div class="flex items-center gap-3 px-6 py-3 bg-red-500/15 border border-red-500/30 rounded-2xl">
                        <div class="w-10 h-10 bg-red-500/20 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-red-400 font-bold">Transaksi Gagal</p>
                            <p class="text-red-300/70 text-xs">Pembelian tidak dapat diproses</p>
                        </div>
                    </div>
                @endif
            </div>

            {{-- Transaction Detail Card --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 overflow-hidden">
                <div class="p-6 space-y-4">
                    <div class="flex justify-between items-center py-3 border-b border-brand-blue-700/30">
                        <span class="text-sm text-white">ID Transaksi</span>
                        <span class="text-white font-bold font-mono">#{{ str_pad($transaction->id, 6, '0', STR_PAD_LEFT) }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-brand-blue-700/30">
                        <span class="text-sm text-white">Produk</span>
                        <span class="text-white font-semibold">{{ $transaction->product->name }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-brand-blue-700/30">
                        <span class="text-sm text-white">Provider</span>
                        <span class="text-white font-medium">{{ $transaction->product->provider->name }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-brand-blue-700/30">
                        <span class="text-sm text-white">Tipe</span>
                        <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $transaction->product->type === 'pulsa' ? 'bg-brand-neon/20 text-white' : 'bg-purple-500/20 text-white' }}">
                            {{ ucfirst($transaction->product->type) }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-brand-blue-700/30">
                        <span class="text-sm text-white">Nomor HP Tujuan</span>
                        <span class="text-white font-mono font-medium">{{ $transaction->customer_phone }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3 border-b border-brand-blue-700/30">
                        <span class="text-sm text-white">Waktu Transaksi</span>
                        <span class="text-white text-sm">{{ $transaction->created_at->format('d M Y, H:i') }}</span>
                    </div>
                    <div class="flex justify-between items-center py-3">
                        <span class="text-white font-semibold">Total Bayar</span>
                        <span class="text-brand-magenta font-extrabold text-xl">Rp {{ number_format($transaction->total_price, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>

            {{-- Admin: Update Status (only for pending transactions) --}}
            @if(Auth::user()->isAdmin() && $transaction->status === 'pending')
                <div class="mt-6 bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-5">
                    <p class="text-xs font-bold text-gray-300 uppercase tracking-wider mb-3">Admin — Proses Transaksi</p>
                    <div class="flex gap-3">
                        <form action="{{ route('transactions.updateStatus', $transaction) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Konfirmasi sukses transaksi ini?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="success">
                            <button type="submit"
                                    class="w-full py-3 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                Proses Sukses
                            </button>
                        </form>
                        <form action="{{ route('transactions.updateStatus', $transaction) }}" method="POST" class="flex-1"
                              onsubmit="return confirm('Tandai transaksi ini sebagai gagal?')">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="status" value="failed">
                            <button type="submit"
                                    class="w-full py-3 bg-red-500/20 hover:bg-red-500/30 text-red-400 font-bold text-sm rounded-xl transition-all border border-red-500/30 flex items-center justify-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                                Tandai Gagal
                            </button>
                        </form>
                    </div>
                </div>
            @endif

            {{-- Actions --}}
            <div class="mt-4 flex flex-col gap-3">
                <a href="{{ route('transactions.index') }}"
                   class="w-full py-3 text-center bg-brand-blue-600/50 hover:bg-brand-blue-600/70 text-white font-semibold text-sm rounded-xl transition-all border border-brand-blue-500/30">
                    Lihat Riwayat Transaksi
                </a>
            </div>

        </div>
    </div>
</x-app-layout>
