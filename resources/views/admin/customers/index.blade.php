<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2.5 bg-brand-magenta/20 rounded-xl">
                <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Manajemen Pelanggan</h2>
                <p class="text-sm text-white">Daftar pengguna (role: user) yang terdaftar di sistem</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Filter Pencarian --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-4 sm:p-5 mb-6">
                <form action="{{ route('admin.customers.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="w-full pl-10 pr-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 text-sm transition-all"
                               placeholder="Cari pelanggan berdasarkan nama atau email...">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-5 py-2.5 bg-brand-neon hover:bg-brand-blue-400 text-white font-semibold text-sm rounded-xl transition-all">
                            Cari
                        </button>
                        @if(request()->has('search') && request('search') != '')
                            <a href="{{ route('admin.customers.index') }}"
                               class="px-4 py-2.5 text-white hover:text-white border border-white/20 hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-xl text-sm font-medium transition-all">
                                Reset
                            </a>
                        @endif
                    </div>
                </form>
            </div>

            {{-- Desktop Table --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 overflow-hidden mb-6">
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-brand-blue-700/30">
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider w-12">#</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Pelanggan</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Alamat Email</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider text-center">Total Transaksi</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider text-right">Total Belanja (Sukses)</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Bergabung</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-blue-700/20">
                            @forelse($customers as $index => $customer)
                                <tr class="hover:bg-brand-blue-700/20 transition-colors">
                                    <td class="py-4 px-6 text-gray-300 font-mono text-xs">{{ $customers->firstItem() + $index }}</td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center text-xs font-bold text-white uppercase border border-brand-blue-600/30">
                                                {{ substr($customer->name, 0, 1) }}
                                            </div>
                                            <span class="font-semibold text-white">{{ $customer->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-white">{{ $customer->email }}</td>
                                    <td class="py-4 px-6 text-center">
                                        <span class="px-2.5 py-1 rounded-full text-xs font-bold bg-brand-neon/20 text-white border border-brand-blue-500/30">
                                            {{ $customer->transactions_count }}
                                        </span>
                                    </td>
                                    <td class="py-4 px-6 text-right font-bold text-brand-magenta">
                                        Rp {{ number_format($customer->transactions_sum_total_price ?? 0, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-6 text-gray-300 text-xs">{{ $customer->created_at->format('d M Y') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-16 text-center">
                                        <div class="w-20 h-20 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-brand-blue-600/30">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                            </svg>
                                        </div>
                                        <p class="font-bold text-white text-lg">Belum ada pelanggan</p>
                                        <p class="text-sm text-white mt-1">Sistem belum memiliki pengguna dengan hak akses pelanggan.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="sm:hidden divide-y divide-brand-blue-700/20">
                    @forelse($customers as $customer)
                        <div class="p-4">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="w-10 h-10 rounded-full bg-white/10 flex items-center justify-center text-sm font-bold text-white uppercase border border-brand-blue-600/30 shrink-0">
                                    {{ substr($customer->name, 0, 1) }}
                                </div>
                                <div>
                                    <p class="font-semibold text-white leading-tight">{{ $customer->name }}</p>
                                    <p class="text-xs text-white mt-0.5">{{ $customer->email }}</p>
                                </div>
                            </div>
                            <div class="grid grid-cols-2 gap-4 mt-3 bg-brand-magenta/30 p-3 rounded-xl border border-brand-blue-700/30">
                                <div>
                                    <p class="text-[10px] text-gray-300 uppercase tracking-wider mb-1">Transaksi</p>
                                    <p class="font-bold text-white">{{ $customer->transactions_count }} kali</p>
                                </div>
                                <div>
                                    <p class="text-[10px] text-gray-300 uppercase tracking-wider mb-1">Total Belanja</p>
                                    <p class="font-bold text-brand-magenta">Rp {{ number_format($customer->transactions_sum_total_price ?? 0, 0, ',', '.') }}</p>
                                </div>
                            </div>
                            <p class="text-[10px] text-gray-400 mt-3 text-center">Bergabung sejak: {{ $customer->created_at->format('d M Y') }}</p>
                        </div>
                    @empty
                        <div class="py-12 text-center px-4">
                            <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-3 border border-brand-blue-600/30">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <p class="font-bold text-white text-base">Belum ada pelanggan ditemukan</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($customers->hasPages())
                    <div class="p-4 sm:p-5 border-t border-brand-blue-700/30">
                        {{ $customers->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
