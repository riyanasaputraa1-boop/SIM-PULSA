<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-brand-magenta/20 rounded-xl">
                    <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-white leading-tight">Kelola Produk</h2>
                    <p class="text-sm text-white">Total: {{ $products->total() }} produk</p>
                </div>
            </div>
            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center justify-center gap-2 px-5 py-2.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all duration-200 shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Produk
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Search & Filters --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-4 sm:p-5 mb-6">
                <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-3">
                    {{-- Search Input --}}
                    <div class="relative flex-1">
                        <svg class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                               class="w-full pl-10 pr-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 text-sm transition-all"
                               placeholder="Cari produk, provider...">
                    </div>

                    {{-- Type Filter --}}
                    <select name="type"
                            class="px-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white text-sm focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all">
                        <option value="">Semua Tipe</option>
                        <option value="pulsa" {{ request('type') === 'pulsa' ? 'selected' : '' }}>Pulsa</option>
                        <option value="data" {{ request('type') === 'data' ? 'selected' : '' }}>Paket Data</option>
                    </select>

                    {{-- Provider Filter --}}
                    <select name="provider_id"
                            class="px-4 py-2.5 bg-[#6E3667] border border-white/20 rounded-xl text-white text-sm focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all">
                        <option value="">Semua Provider</option>
                        @foreach($providers as $provider)
                            <option value="{{ $provider->id }}" {{ request('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="px-5 py-2.5 bg-brand-neon hover:bg-brand-blue-400 text-white font-semibold text-sm rounded-xl transition-all">
                            Cari
                        </button>
                        @if(request()->hasAny(['search', 'type', 'provider_id']))
                            <a href="{{ route('admin.products.index') }}"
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
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider w-12">#</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Produk</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Provider</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Tipe</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Nominal</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Harga</th>
                                <th class="text-left py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Status</th>
                                <th class="text-right py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-blue-700/20">
                            @forelse($products as $index => $product)
                                <tr class="hover:bg-brand-blue-700/20 transition-colors">
                                    <td class="py-4 px-6 text-gray-300">{{ $products->firstItem() + $index }}</td>
                                    <td class="py-4 px-6 font-semibold text-white">{{ $product->name }}</td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-2">
                                            @if($product->provider && $product->provider->logo)
                                                <img src="{{ Storage::url($product->provider->logo) }}" alt="{{ $product->provider->name }}" class="w-6 h-6 object-contain bg-white/10 rounded-full p-0.5 border border-brand-blue-700/30">
                                            @else
                                                <div class="w-6 h-6 rounded-full bg-white/10 flex items-center justify-center text-xs font-bold text-white uppercase border border-brand-blue-600/30">
                                                    {{ substr($product->provider->name ?? '?', 0, 1) }}
                                                </div>
                                            @endif
                                            <span class="text-white">{{ $product->provider->name ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6">
                                        @if($product->type === 'pulsa')
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-brand-neon/20 text-white">Pulsa</span>
                                        @else
                                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold bg-purple-500/20 text-white">Data</span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6 text-white font-medium">Rp {{ number_format($product->nominal, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6 text-brand-magenta font-bold">Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                                    <td class="py-4 px-6">
                                        @if($product->is_active)
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-green-500 text-white">
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center justify-center px-3 py-1 rounded-full text-xs font-semibold bg-red-500 text-white">
                                                Habis
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.products.edit', $product) }}"
                                               class="p-2 text-white hover:text-brand-magenta hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-lg transition-all" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form id="delete-product-{{ $product->id }}" action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                                @csrf @method('DELETE')
                                                <button type="button" onclick="confirmDelete('Hapus Produk', 'Yakin ingin menghapus produk {{ $product->name }}?', 'delete-product-{{ $product->id }}')" class="p-2 text-white hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all" title="Hapus">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                    </svg>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-16 text-center">
                                        <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-brand-blue-600/30">
                                            <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                            </svg>
                                        </div>
                                        <p class="font-bold text-white text-lg">Tidak ada produk ditemukan</p>
                                        <p class="text-sm text-white mt-1">Coba ubah filter atau tambahkan produk baru.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="sm:hidden divide-y divide-brand-blue-700/20">
                    @forelse($products as $product)
                        <div class="p-4">
                            <div class="flex items-start justify-between mb-2">
                                <div>
                                    <p class="font-semibold text-white">{{ $product->name }}</p>
                                    <div class="flex items-center gap-2 mt-1">
                                        <div class="flex items-center gap-1.5">
                                            @if($product->provider && $product->provider->logo)
                                                <img src="{{ Storage::url($product->provider->logo) }}" alt="{{ $product->provider->name }}" class="w-4 h-4 object-contain bg-white/10 rounded-full p-0.5">
                                            @else
                                                <div class="w-4 h-4 rounded-full bg-white/10 flex items-center justify-center text-[10px] font-bold text-white uppercase border border-brand-blue-600/30">
                                                    {{ substr($product->provider->name ?? '?', 0, 1) }}
                                                </div>
                                            @endif
                                            <span class="text-xs text-gray-300">{{ $product->provider->name ?? '-' }}</span>
                                        </div>
                                        <span class="text-blue-600">•</span>
                                        @if($product->type === 'pulsa')
                                            <span class="text-xs font-semibold text-white">Pulsa</span>
                                        @else
                                            <span class="text-xs font-semibold text-white">Data</span>
                                        @endif
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    @if($product->is_active)
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-green-500 text-white">
                                            Tersedia
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-semibold bg-red-500 text-white">
                                            Habis
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="flex items-center justify-between mt-3">
                                <div class="flex items-center gap-4">
                                    <div>
                                        <p class="text-xs text-gray-300">Nominal</p>
                                        <p class="text-sm font-bold text-white">Rp {{ number_format($product->nominal, 0, ',', '.') }}</p>
                                    </div>
                                    <div>
                                        <p class="text-xs text-gray-300">Harga</p>
                                        <p class="text-sm font-bold text-brand-magenta">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.products.edit', $product) }}" class="p-2 text-white hover:text-brand-magenta rounded-lg">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form id="mobile-delete-product-{{ $product->id }}" action="{{ route('admin.products.destroy', $product) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete('Hapus Produk', 'Yakin ingin menghapus?', 'mobile-delete-product-{{ $product->id }}')" class="p-2 text-white hover:text-red-400 rounded-lg"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="py-12 text-center px-4">
                            <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-3 border border-brand-blue-600/30">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                                </svg>
                            </div>
                            <p class="font-bold text-white text-base">Tidak ada produk ditemukan</p>
                        </div>
                    @endforelse
                </div>

                {{-- Pagination --}}
                @if($products->hasPages())
                    <div class="p-4 sm:p-5 border-t border-brand-blue-700/30">
                        {{ $products->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
