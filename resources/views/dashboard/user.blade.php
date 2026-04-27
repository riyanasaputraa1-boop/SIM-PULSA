<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <div class="p-2.5 bg-brand-magenta/20 rounded-xl">
                <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" />
                </svg>
            </div>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Katalog Produk</h2>
                <p class="text-sm text-white">Pilih provider untuk melanjutkan pembelian</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Tab Navigation --}}
            <div class="space-y-6 mb-8 mt-2">
                <div class="flex gap-1 p-1 bg-white/10 backdrop-blur-md shadow-lg rounded-xl w-fit border border-white/10">
                    <a href="{{ route('dashboard', ['type' => 'pulsa']) }}"
                       class="px-6 py-2.5 rounded-lg text-sm font-bold transition-all duration-200 flex items-center gap-2 {{ $type === 'pulsa' ? 'bg-brand-magenta text-white shadow-lg shadow-brand-magenta/30' : 'text-white hover:text-white hover:bg-white/10' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                        </svg>
                        Pulsa
                    </a>
                    <a href="{{ route('dashboard', ['type' => 'data']) }}"
                       class="px-6 py-2.5 rounded-lg text-sm font-bold transition-all duration-200 flex items-center gap-2 {{ $type === 'data' ? 'bg-brand-magenta text-white shadow-lg shadow-brand-magenta/30' : 'text-white hover:text-white hover:bg-white/10' }}">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0" />
                        </svg>
                        Paket Data
                    </a>
                </div>
            </div>

            {{-- Grid Provider --}}
            @if($providers->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    @foreach($providers as $provider)
                        <a href="{{ route('catalog.show', ['provider' => $provider->id, 'type' => $type]) }}" 
                           class="bg-white/10 backdrop-blur-md shadow-lg border border-white/10 rounded-2xl hover:shadow-xl hover:shadow-brand-magenta/10 hover:border-brand-magenta/30 transition-all duration-300 p-6 flex flex-col items-center justify-center text-center group">
                            @if($provider->logo)
                                <img src="{{ filter_var($provider->logo, FILTER_VALIDATE_URL) ? $provider->logo : Storage::url($provider->logo) }}" 
                                     alt="{{ $provider->name }}" 
                                     class="w-16 h-16 object-contain mb-3 group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="w-16 h-16 bg-white/10 text-white border border-white/10 rounded-full flex items-center justify-center font-bold text-xl mb-3 group-hover:scale-105 transition-transform duration-300">
                                    {{ strtoupper(substr($provider->name, 0, 2)) }}
                                </div>
                            @endif
                            <h3 class="font-bold text-white">{{ $provider->name }}</h3>
                            <p class="text-xs text-white mt-1">{{ $provider->products_count }} Produk</p>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-white/10 py-16 px-6 text-center">
                    <div class="w-16 h-16 border-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                        </svg>
                    </div>
                    <p class="text-white font-medium">Belum ada Provider tersedia</p>
                    <p class="text-gray-300 text-sm mt-1">Provider {{ $type === 'pulsa' ? 'pulsa' : 'paket data' }} belum tersedia saat ini.</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
