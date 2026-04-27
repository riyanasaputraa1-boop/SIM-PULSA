<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="p-2.5 bg-brand-magenta/20 rounded-xl">
                    <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                </div>
                <div>
                    <h2 class="font-bold text-xl text-white leading-tight">Kelola Provider</h2>
                    <p class="text-sm text-white">Daftar provider telekomunikasi</p>
                </div>
            </div>
            <a href="{{ route('admin.providers.create') }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all duration-200 shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Provider
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Table --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 overflow-hidden mb-6">
                {{-- Desktop Table --}}
                <div class="hidden sm:block overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead>
                            <tr class="border-b border-brand-blue-700/30">
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider w-12">#</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Nama Provider</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Deskripsi</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider">Jumlah Produk</th>
                                <th class="py-4 px-6 font-semibold text-white text-xs uppercase tracking-wider text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-brand-blue-700/20">
                            @forelse($providers as $index => $provider)
                                <tr class="hover:bg-brand-blue-700/20 transition-colors">
                                    <td class="py-4 px-6 text-gray-300">{{ $index + 1 }}</td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center gap-3">
                                            @if($provider->logo)
                                                <img src="{{ filter_var($provider->logo, FILTER_VALIDATE_URL) ? $provider->logo : Storage::url($provider->logo) }}" alt="{{ $provider->name }}" class="w-10 h-10 object-contain rounded-md bg-white/10 border border-brand-blue-700/30 p-1 shadow-sm">
                                            @else
                                                <div class="w-10 h-10 bg-white/10 text-white rounded-lg flex items-center justify-center font-bold text-sm shadow-sm border border-brand-blue-600/30">
                                                    {{ strtoupper(substr($provider->name, 0, 2)) }}
                                                </div>
                                            @endif
                                            <span class="font-semibold text-white">{{ $provider->name }}</span>
                                        </div>
                                    </td>
                                    <td class="py-4 px-6 text-white max-w-xs truncate">{{ $provider->description ?? '-' }}</td>
                                    <td class="py-4 px-6">
                                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-brand-neon/20 text-white border border-brand-blue-500/30">
                                            {{ $provider->products_count }} produk
                                        </span>
                                    </td>
                                    <td class="py-4 px-6">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.providers.edit', $provider) }}"
                                               class="p-2 text-white hover:text-brand-magenta hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-lg transition-all" title="Edit">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </a>
                                            <form id="delete-provider-{{ $provider->id }}" action="{{ route('admin.providers.destroy', $provider) }}" method="POST">
                                                @csrf
                                                @method('DELETE')
                                                <button type="button" onclick="confirmDelete('Hapus Provider', 'Yakin ingin menghapus provider {{ $provider->name }}?', 'delete-provider-{{ $provider->id }}')" class="p-2 text-white hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-all" title="Hapus">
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
                                    <td colspan="5" class="py-16 text-center">
                                        <div class="w-20 h-20 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-4 border border-brand-blue-600/30">
                                            <svg class="w-10 h-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                            </svg>
                                        </div>
                                        <p class="font-bold text-white text-lg">Belum ada provider</p>
                                        <p class="text-sm text-white mt-1">Tambahkan provider pertama Anda.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Mobile Cards --}}
                <div class="sm:hidden divide-y divide-brand-blue-700/20">
                    @forelse($providers as $index => $provider)
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center gap-3">
                                    @if($provider->logo)
                                        <img src="{{ filter_var($provider->logo, FILTER_VALIDATE_URL) ? $provider->logo : Storage::url($provider->logo) }}" alt="{{ $provider->name }}" class="w-10 h-10 object-contain rounded-md bg-white/10 border border-brand-blue-700/30 p-1 shadow-sm">
                                    @else
                                        <div class="w-10 h-10 bg-white/10 text-white rounded-lg flex items-center justify-center shadow-sm font-bold text-sm border border-brand-blue-600/30">
                                            {{ strtoupper(substr($provider->name, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-white">{{ $provider->name }}</p>
                                        <p class="text-xs text-white">{{ $provider->products_count }} produk</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-1">
                                    <a href="{{ route('admin.providers.edit', $provider) }}" class="p-2 text-white hover:text-brand-magenta hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                                    </a>
                                    <form id="mobile-delete-provider-{{ $provider->id }}" action="{{ route('admin.providers.destroy', $provider) }}" method="POST">
                                        @csrf @method('DELETE')
                                        <button type="button" onclick="confirmDelete('Hapus Provider', 'Yakin ingin menghapus?', 'mobile-delete-provider-{{ $provider->id }}')" class="p-2 text-white hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg></button>
                                    </form>
                                </div>
                            </div>
                            <p class="text-sm text-white line-clamp-2 mt-2">{{ $provider->description ?? '-' }}</p>
                        </div>
                    @empty
                        <div class="py-12 text-center px-4">
                            <div class="w-16 h-16 bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-full flex items-center justify-center mx-auto mb-3 border border-brand-blue-600/30">
                                <svg class="w-8 h-8 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5" />
                                </svg>
                            </div>
                            <p class="font-bold text-white text-base">Belum ada provider</p>
                        </div>
                    @endforelse
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
