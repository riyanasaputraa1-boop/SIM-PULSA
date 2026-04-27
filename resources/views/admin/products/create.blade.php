<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.products.index') }}" class="p-2 text-white hover:text-white hover:bg-white/10 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Tambah Produk</h2>
                <p class="text-sm text-white">Tambahkan produk pulsa atau paket data baru</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-6 sm:p-8">
                <form action="{{ route('admin.products.store') }}" method="POST">
                    @csrf

                    {{-- Provider --}}
                    <div class="mb-6">
                        <label for="provider_id" class="block text-sm font-semibold text-white mb-2">Provider <span class="text-red-400">*</span></label>
                        <select name="provider_id" id="provider_id" required
                                class="w-full px-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all">
                            <option value="" class="text-white">-- Pilih Provider --</option>
                            @foreach($providers as $provider)
                                <option value="{{ $provider->id }}" class="text-white" {{ old('provider_id') == $provider->id ? 'selected' : '' }}>{{ $provider->name }}</option>
                            @endforeach
                        </select>
                        @error('provider_id')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Name --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-white mb-2">Nama Produk <span class="text-red-400">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required
                               class="w-full px-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all"
                               placeholder="Contoh: Pulsa Telkomsel 10K">
                        @error('name')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Type --}}
                    <div class="mb-6">
                        <label for="type" class="block text-sm font-semibold text-white mb-2">Tipe Produk <span class="text-red-400">*</span></label>
                        <select name="type" id="type" required
                                class="w-full px-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all">
                            <option value="" class="text-white">-- Pilih Tipe --</option>
                            <option value="pulsa" class="text-white" {{ old('type') === 'pulsa' ? 'selected' : '' }}>Pulsa</option>
                            <option value="data" class="text-white" {{ old('type') === 'data' ? 'selected' : '' }}>Paket Data</option>
                        </select>
                        @error('type')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Nominal & Price --}}
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                        <div>
                            <label for="nominal" class="block text-sm font-semibold text-white mb-2">Nominal <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm font-medium">Rp</span>
                                <input type="number" name="nominal" id="nominal" value="{{ old('nominal') }}" required min="1"
                                       class="w-full pl-10 pr-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all"
                                       placeholder="10000">
                            </div>
                            @error('nominal')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="price" class="block text-sm font-semibold text-white mb-2">Harga Jual <span class="text-red-400">*</span></label>
                            <div class="relative">
                                <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-300 text-sm font-medium">Rp</span>
                                <input type="number" name="price" id="price" value="{{ old('price') }}" required min="1"
                                       class="w-full pl-10 pr-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all"
                                       placeholder="12000">
                            </div>
                            @error('price')
                                <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- Is Active --}}
                    <div class="mb-8">
                        <label class="flex items-center gap-3 cursor-pointer group">
                            <div class="relative">
                                <input type="checkbox" name="is_active" value="1" class="sr-only peer" {{ old('is_active', true) ? 'checked' : '' }}>
                                <div class="w-11 h-6 bg-brand-magenta/60 border border-white/20 rounded-full peer-checked:bg-brand-magenta transition-all"></div>
                                <div class="absolute left-0.5 top-0.5 w-5 h-5 bg-white/10 rounded-full shadow-sm peer-checked:translate-x-5 transition-transform"></div>
                            </div>
                            <span class="text-sm font-medium text-white group-hover:text-white transition-colors">Produk Aktif (tampil di katalog)</span>
                        </label>
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.products.index') }}"
                           class="px-5 py-2.5 text-white hover:text-white border border-white/20 hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-xl text-sm font-medium transition-all">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40">
                            Simpan Produk
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
