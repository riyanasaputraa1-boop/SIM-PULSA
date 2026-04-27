<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 relative">
            <h2 class="font-bold text-xl text-white leading-tight">Pembayaran QRIS</h2>
            <p class="text-sm text-white">Harap selesaikan pembayaran sesuai limit waktu.</p>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            
            <div x-data="qrisTimer()" class="bg-white/10 backdrop-blur-md shadow-lg rounded-2xl border border-brand-blue-700/40 p-6 shadow-xl relative overflow-hidden text-center">
                
                {{-- Decorative light --}}
                <div class="absolute -top-12 -right-12 w-32 h-32 bg-brand-magenta/20 rounded-full blur-2xl"></div>
                <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-brand-neon/20 rounded-full blur-2xl"></div>

                <div class="relative z-10">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/d/d0/QR_code_for_mobile_English_Wikipedia.svg" 
                         alt="QR Code Dummy" 
                         class="w-48 h-48 mx-auto p-3 bg-white/10 rounded-xl mb-6 backdrop-blur-md shadow-lg border-4 border-brand-magenta/50">

                    <p class="text-sm text-white">Total Tagihan:</p>
                    <p class="text-3xl font-extrabold text-brand-magenta mt-1 drop-backdrop-blur-md shadow-lg">
                        Rp {{ number_format($transaction->total_price, 0, ',', '.') }}
                    </p>

                    <div class="mt-6 mb-8 py-3 bg-[#6E3667] rounded-xl border border-white/20 flex flex-col items-center justify-center">
                        <span class="text-xs text-white font-semibold mb-1 uppercase tracking-wider">Sisa Waktu</span>
                        <span x-text="formattedTime" class="text-2xl font-bold font-mono text-white animate-pulse"></span>
                    </div>

                    <a href="{{ route('transactions.show', $transaction) }}" 
                       class="block w-full py-3.5 bg-brand-magenta hover:bg-[#535353] text-white font-bold text-sm rounded-xl transition-all duration-200 shadow-lg shadow-brand-magenta/25 hover:shadow-brand-magenta/40 active:scale-[0.98]">
                        Saya Sudah Bayar / Cek Detail
                    </a>
                </div>
            </div>

        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('qrisTimer', () => ({
                timeLength: 180, // 3 minutes in seconds
                
                init() {
                    const timer = setInterval(() => {
                        this.timeLength -= 1;
                        
                        if (this.timeLength <= 0) {
                            clearInterval(timer);
                            window.location.href = "{{ route('transactions.show', $transaction) }}";
                        }
                    }, 1000);
                },

                get formattedTime() {
                    if (this.timeLength <= 0) return '00:00';
                    const minutes = Math.floor(this.timeLength / 60);
                    const seconds = this.timeLength % 60;
                    return String(minutes).padStart(2, '0') + ':' + String(seconds).padStart(2, '0');
                }
            }))
        })
    </script>
    @endpush
</x-app-layout>
