<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('dashboard') }}" class="p-2 text-white hover:text-white hover:bg-white/10 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Konfirmasi Pembelian</h2>
                <p class="text-sm text-white">Pastikan data pembelian Anda sudah benar</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-lg mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Error Message --}}
            @if(session('error'))
                <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
                     class="mb-6 p-4 bg-red-500/15 border border-red-500/30 rounded-xl flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <p class="text-red-300 text-sm font-medium">{{ session('error') }}</p>
                </div>
            @endif

            {{-- Product Summary Card --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 overflow-hidden mb-6">
                <div class="relative bg-white/10 p-5 overflow-hidden">
                    <div class="absolute -top-6 -right-6 w-24 h-24 bg-brand-magenta/20 rounded-full blur-xl"></div>
                    <div class="flex items-center justify-between relative">
                        <span class="text-xs font-bold text-brand-magenta bg-brand-magenta/15 px-3 py-1 rounded-full">
                            {{ $product->provider->name }}
                        </span>
                        <span class="text-xs font-bold text-white/70 bg-white/10/10 px-3 py-1 rounded-full uppercase">
                            {{ $product->type }}
                        </span>
                    </div>
                    <p class="text-white font-bold text-xl mt-3 relative">{{ $product->name }}</p>
                </div>
                <div class="p-5">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs text-gray-300 font-medium">{{ $product->type === 'pulsa' ? 'Nominal' : 'Kuota' }}</p>
                            <p class="text-lg font-extrabold text-white mt-0.5">
                                @if($product->type === 'pulsa')
                                    Rp {{ number_format($product->nominal, 0, ',', '.') }}
                                @else
                                    {{ number_format($product->nominal, 0, ',', '.') }} MB
                                @endif
                            </p>
                        </div>
                        <div class="text-right">
                            <p class="text-xs text-gray-300 font-medium">Total Bayar</p>
                            <p class="text-2xl font-extrabold text-brand-magenta mt-0.5">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Purchase Form --}}
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-6">
                <form action="{{ route('transactions.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ $product->id }}">

                    {{-- Customer Phone --}}
                    <div class="mb-6">
                        <label for="customer_phone" class="block text-sm font-semibold text-white mb-2">
                            Nomor HP Tujuan <span class="text-red-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute left-4 top-1/2 -translate-y-1/2 flex items-center gap-2">
                                <svg class="w-4 h-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                                <span class="text-gray-300/60 text-sm">|</span>
                            </div>
                            <input type="tel" name="customer_phone" id="customer_phone" value="{{ old('customer_phone') }}" required
                                   class="w-full pl-14 pr-4 py-3.5 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all text-lg tracking-wider"
                                   placeholder="08xxxxxxxxxx" maxlength="15" inputmode="numeric">
                        </div>
                        @error('customer_phone')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                        <p class="mt-2 text-xs text-gray-300/70">Masukkan nomor HP yang akan diisi pulsa/data</p>
                    </div>

                    {{-- Payment Method --}}
                    <div class="mb-6">
                        <label class="block text-sm font-semibold text-white mb-2">
                            Pilih Pembayaran <span class="text-red-400">*</span>
                        </label>
                        <div class="grid grid-cols-1 gap-4">
                            <label class="relative cursor-pointer">
                                <input type="radio" name="payment_method" value="QRIS" class="peer sr-only" checked readonly>
                                <div class="p-4 bg-[#6E3667] border border-brand-mint-400 ring-1 ring-brand-mint-400 rounded-xl transition-all">
                                    <div class="flex items-center gap-3 mb-2">
                                        <svg class="w-6 h-6 text-brand-magenta" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm14 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                                        </svg>
                                        <span class="font-bold text-white">QRIS</span>
                                    </div>
                                    <p class="text-xs text-white">Scan via m-Banking</p>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Order Summary --}}
                    <div class="bg-brand-magenta/40 rounded-xl p-4 mb-6 border border-brand-blue-700/30">
                        <h4 class="text-xs font-semibold text-white uppercase tracking-wider mb-3">Ringkasan Pesanan</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-white">Produk</span>
                                <span class="text-white font-medium">{{ $product->name }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-white">Provider</span>
                                <span class="text-white font-medium">{{ $product->provider->name }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-white">{{ $product->type === 'pulsa' ? 'Nominal' : 'Kuota' }}</span>
                                <span class="text-white font-medium">
                                    @if($product->type === 'pulsa')
                                        Rp {{ number_format($product->nominal, 0, ',', '.') }}
                                    @else
                                        {{ number_format($product->nominal, 0, ',', '.') }} MB
                                    @endif
                                </span>
                            </div>
                            <div class="border-t border-brand-blue-700/30 pt-2 mt-2">
                                <div class="flex justify-between">
                                    <span class="text-white font-semibold">Total Bayar</span>
                                    <span class="text-brand-magenta font-extrabold text-lg">Rp {{ number_format($product->price, 0, ',', '.') }}</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex flex-col gap-3">
                        <button type="submit"
                                class="w-full py-3.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all duration-200 shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40 active:scale-[0.98]">
                            <span class="flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Konfirmasi Pembelian
                            </span>
                        </button>
                        <a href="{{ route('dashboard') }}"
                           class="w-full py-3 text-center text-white hover:text-white border border-white/20 hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-xl text-sm font-medium transition-all">
                            Kembali ke Katalog
                        </a>
                    </div>
                </form>
            </div>

        </div>
    </div>
</x-app-layout>
