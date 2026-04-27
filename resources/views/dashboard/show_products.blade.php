<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start flex-col gap-4">
            <a href="{{ route('dashboard', ['type' => $type]) }}" class="inline-flex items-center gap-2 text-sm font-medium text-white hover:text-white transition-colors bg-white/10 px-3 py-1.5 rounded-lg border border-white/20">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali ke Daftar Provider
            </a>
            <div class="flex items-center gap-4">
                @if($provider->logo)
                    <div class="p-2 bg-white/10 rounded-xl">
                        <img src="{{ filter_var($provider->logo, FILTER_VALIDATE_URL) ? $provider->logo : Storage::url($provider->logo) }}" alt="{{ $provider->name }}" class="w-10 h-10 object-contain">
                    </div>
                @else
                    <div class="w-14 h-14 bg-white/10 flex items-center justify-center rounded-xl font-bold text-white text-xl border border-brand-blue-600/30">
                        {{ strtoupper(substr($provider->name, 0, 2)) }}
                    </div>
                @endif
                <div>
                    <h2 class="font-bold text-xl text-white leading-tight">Produk {{ $provider->name }}</h2>
                    <p class="text-sm text-brand-magenta capitalize">Katalog {{ $type }}</p>
                </div>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            @if($products->count() > 0)
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach($products as $product)
                        <div class="group relative overflow-hidden bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 hover:border-brand-magenta/30 shadow-lg hover:shadow-xl hover:shadow-brand-magenta/10 transition-all duration-300">
                            {{-- Card Header --}}
                            <div class="relative {{ $type === 'pulsa' ? 'bg-white/10' : 'bg-gradient-to-br from-brand-blue-600 to-brand-blue-900' }} p-5 overflow-hidden">
                                <div class="absolute -top-6 -right-6 w-24 h-24 bg-brand-magenta/20 rounded-full blur-xl group-hover:bg-brand-magenta/30 transition-all"></div>
                                <div class="absolute bottom-0 right-4 w-16 h-16 bg-brand-magenta/10 rounded-full blur-lg"></div>
                                <div class="relative flex items-center justify-between">
                                    <span class="text-xs font-bold text-brand-magenta bg-brand-magenta/15 px-3 py-1 rounded-full">
                                        {{ $provider->name }}
                                    </span>
                                    <svg class="w-5 h-5 text-white/40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        @if($type === 'pulsa')
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                        @else
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.858 15.355-5.858 21.213 0" />
                                        @endif
                                    </svg>
                                </div>
                                <p class="text-white font-bold text-lg mt-3 relative">{{ $product->name }}</p>
                            </div>
                            {{-- Card Body --}}
                            <div class="p-5">
                                <div class="flex items-center justify-between mb-5">
                                    <div>
                                        <p class="text-xs text-gray-300 font-medium">{{ $type === 'pulsa' ? 'Nominal' : 'Kuota' }}</p>
                                        <p class="text-xl font-extrabold text-white mt-0.5">
                                            @if($type === 'pulsa')
                                                Rp {{ number_format($product->nominal, 0, ',', '.') }}
                                            @else
                                                {{ number_format($product->nominal, 0, ',', '.') }} MB
                                            @endif
                                        </p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-xs text-gray-300 font-medium">Harga</p>
                                        <p class="text-lg font-bold text-brand-magenta mt-0.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('transactions.create', $product) }}" class="block w-full py-3 text-center bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all duration-200 shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40 active:scale-[0.98]">
                                    Beli Sekarang
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 py-16 px-6 text-center">
                    <div class="w-16 h-16 border-white/10 rounded-2xl flex items-center justify-center mx-auto mb-4">
                        <svg class="w-8 h-8 text-brand-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                        </svg>
                    </div>
                    <p class="text-white font-medium whitespace-pre-wrap">Belum ada produk {{ $type }} tersedia untuk {{ $provider->name }}</p>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
