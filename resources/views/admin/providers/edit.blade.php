<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.providers.index') }}" class="p-2 text-white hover:text-white hover:bg-white/10 rounded-lg transition-all">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
            </a>
            <div>
                <h2 class="font-bold text-xl text-white leading-tight">Edit Provider</h2>
                <p class="text-sm text-white">Edit data provider: {{ $provider->name }}</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-6 sm:p-8">
                <form action="{{ route('admin.providers.update', $provider) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    {{-- Name --}}
                    <div class="mb-6">
                        <label for="name" class="block text-sm font-semibold text-white mb-2">Nama Provider <span class="text-red-400">*</span></label>
                        <input type="text" name="name" id="name" value="{{ old('name', $provider->name) }}" required
                               class="w-full px-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all">
                        @error('name')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div class="mb-8">
                        <label for="description" class="block text-sm font-semibold text-white mb-2">Deskripsi</label>
                        <textarea name="description" id="description" rows="4"
                                  class="w-full px-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white placeholder-white/60 focus:border-brand-magenta focus:ring-2 focus:ring-brand-magenta/20 transition-all resize-none">{{ old('description', $provider->description) }}</textarea>
                        @error('description')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Logo --}}
                    <div class="mb-6">
                        <label for="logo" class="block text-sm font-semibold text-white mb-2">Logo Provider</label>
                        @if($provider->logo)
                            <div class="mb-3">
                                <img src="{{ filter_var($provider->logo, FILTER_VALIDATE_URL) ? $provider->logo : Storage::url($provider->logo) }}" alt="Logo {{ $provider->name }}" class="w-16 h-16 object-contain rounded-md bg-white/10 p-1">
                            </div>
                        @endif
                        <input type="file" name="logo" id="logo" accept="image/*"
                               class="w-full px-4 py-3 bg-[#6E3667] border border-white/20 rounded-xl text-white file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-brand-magenta/20 file:text-brand-magenta hover:file:bg-brand-magenta/30 transition-all">
                        @error('logo')
                            <p class="mt-2 text-sm text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3">
                        <a href="{{ route('admin.providers.index') }}"
                           class="px-5 py-2.5 text-white hover:text-white border border-white/20 hover:bg-brand-magenta text-brand-neon placeholder-brand-neon/70 font-semibold border-brand-neon/20 rounded-xl text-sm font-medium transition-all">
                            Batal
                        </a>
                        <button type="submit"
                                class="px-6 py-2.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40">
                            Update Provider
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
