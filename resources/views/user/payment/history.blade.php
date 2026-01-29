<x-app-layout>
    <div class="bg-gray-50 min-h-screen pb-20 -mt-24">
        <!-- Hero Section -->
        <div class="relative bg-indigo-900 text-white overflow-hidden rounded-b-[3rem] shadow-xl mb-12">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-900 opacity-95">
                </div>
                <div
                    class="absolute top-0 left-0 -tl-40 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
                </div>
                <div
                    class="absolute bottom-0 right-0 -br-40 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
                </div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-16 lg:pt-40 lg:pb-20 text-center">
                <h1 class="text-3xl md:text-5xl font-extrabold tracking-tight mb-4 text-white">
                    Riwayat Transaksi
                </h1>
                <p class="max-w-xl mx-auto text-indigo-100 font-light text-lg">
                    Pantau semua aktivitas pembayaran dan status pesanan tiket Anda.
                </p>
            </div>
        </div>

        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 -mt-20 relative z-10">
            @if ($bookings->isEmpty())
                <div class="bg-white rounded-3xl shadow-xl overflow-hidden p-12 text-center border border-gray-100">
                    <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mx-auto mb-6">
                        <svg class="w-12 h-12 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum ada riwayat transaksi</h3>
                    <p class="text-gray-500 mb-8 max-w-md mx-auto">Anda belum melakukan transaksi apapun. Yuk mulai
                        petualangan Anda sekarang!</p>
                    <a href="{{ route('user.flights.index') }}"
                        class="px-8 py-3 bg-indigo-600 text-white font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 transition-all transform hover:-translate-y-1 inline-flex items-center gap-2">
                        <span>Cari Penerbangan</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                        </svg>
                    </a>
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($bookings as $booking)
                        <div
                            class="bg-white rounded-2xl shadow-md border border-gray-100 hover:shadow-lg transition-shadow duration-300 overflow-hidden group">
                            <div class="p-6 md:p-8 flex flex-col md:flex-row items-center gap-6 md:gap-8">
                                <!-- Left: Icon & Airline -->
                                <div class="flex items-center gap-4 w-full md:w-auto md:min-w-[200px]">
                                    <div
                                        class="w-14 h-14 rounded-2xl bg-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-lg border border-indigo-100 shrink-0">
                                        {{ substr($booking->flight->airline->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <h4 class="font-bold text-gray-900 text-lg">
                                            {{ $booking->flight->airline->name }}</h4>
                                        <div class="flex items-center gap-2 text-xs mt-1">
                                            <span
                                                class="bg-gray-100 text-gray-500 px-2 py-0.5 rounded font-mono">{{ $booking->booking_code }}</span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Middle: Route & Date -->
                                <div class="flex-1 w-full md:border-l md:border-r md:border-gray-100 md:px-8">
                                    <div class="flex items-center justify-between mb-2">
                                        <span
                                            class="font-bold text-gray-700">{{ $booking->flight->fromAirport->city }}</span>
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M14 5l7 7m0 0l-7 7m7-7H3" />
                                        </svg>
                                        <span
                                            class="font-bold text-gray-700">{{ $booking->flight->toAirport->city }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-sm text-gray-500">
                                        <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                        <span>{{ $booking->created_at->format('d M Y, H:i') }}</span>
                                        <span class="text-gray-300 mx-1">•</span>
                                        <span class="text-gray-500">
                                            @if ($booking->payment_method == 'transfer_bank')
                                                Transfer Bank
                                            @elseif($booking->payment_method == 'retail')
                                                Gerai Retail
                                            @else
                                                {{ $booking->payment_method ? ucwords(str_replace('_', ' ', $booking->payment_method)) : '-' }}
                                            @endif
                                        </span>
                                    </div>
                                </div>

                                <!-- Right: Amount & Status & Action -->
                                <div
                                    class="w-full md:w-auto md:text-right flex flex-col items-center md:items-end gap-3 md:min-w-[180px]">
                                    <div class="text-xl font-black text-indigo-600">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </div>

                                    @php
                                        $statusConfig = [
                                            'paid' => ['bg-green-100', 'text-green-700', 'bg-green-500', 'Lunas'],
                                            'confirmed' => ['bg-green-100', 'text-green-700', 'bg-green-500', 'Lunas'],
                                            'pending_verification' => [
                                                'bg-blue-100',
                                                'text-blue-700',
                                                'bg-blue-500',
                                                'Verifikasi',
                                            ],
                                            'waiting_payment' => [
                                                'bg-orange-100',
                                                'text-orange-700',
                                                'bg-orange-500',
                                                'Belum Bayar',
                                            ],
                                            'cancelled' => ['bg-red-100', 'text-red-700', 'bg-red-500', 'Dibatalkan'],
                                            'expired' => ['bg-gray-100', 'text-gray-700', 'bg-gray-500', 'Kadaluarsa'],
                                        ];

                                        $s =
                                            $booking->status === 'confirmed'
                                                ? 'confirmed'
                                                : ($booking->status === 'cancelled'
                                                    ? 'cancelled'
                                                    : $booking->payment_status);
                                        $config = $statusConfig[$s] ?? [
                                            'bg-gray-100',
                                            'text-gray-600',
                                            'bg-gray-400',
                                            $s,
                                        ];
                                    @endphp

                                    <div class="flex items-center gap-3 w-full md:w-auto">
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold {{ $config[0] }} {{ $config[1] }} border border-transparent">
                                            <span
                                                class="w-1.5 h-1.5 rounded-full {{ $config[2] }} mr-1.5 {{ $s === 'waiting_payment' ? 'animate-pulse' : '' }}"></span>
                                            {{ $config[3] }}
                                        </span>

                                        @if ($booking->payment_status == 'waiting_payment' && $booking->status != 'cancelled')
                                            <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                                                class="flex-1 md:flex-none px-4 py-2 bg-orange-500 text-white text-xs font-bold rounded-lg shadow-md hover:bg-orange-600 transition-colors text-center hover:shadow-orange-200/50">
                                                Bayar
                                            </a>
                                        @else
                                            <button onclick="openModal({{ $booking->id }})"
                                                class="flex-1 md:flex-none px-4 py-2 bg-white text-gray-600 border border-gray-200 text-xs font-bold rounded-lg hover:bg-gray-50 hover:text-indigo-600 hover:border-indigo-200 transition-colors">
                                                Detail
                                            </button>
                                        @endif
                                    </div>
                                </div>
                            </div>

                            <!-- Expandable Details (Optional/Design Flair) -->
                            <div class="h-1 w-full bg-gradient-to-r from-transparent via-gray-100 to-transparent"></div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination (if applicable in future, currently gets all) -->
                <div class="mt-8 text-center text-xs text-gray-400">
                    Menampilkan {{ $bookings->count() }} transaksi terakhir
                </div>
            @endif
        </div>
    </div>

    <!-- Modal Container -->
    <div id="modal-container"></div>

    <script>
        function openModal(id) {
            const container = document.getElementById('modal-container');
            container.innerHTML = `
                <div class="fixed inset-0 bg-black/60 backdrop-blur-sm z-50 flex items-center justify-center p-4 animate-fade-in">
                    <div class="bg-white rounded-3xl p-8 shadow-2xl flex flex-col items-center animate-scale-up">
                        <svg class="animate-spin h-10 w-10 text-indigo-600 mb-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <p class="text-gray-600 font-medium">Memuat detail...</p>
                    </div>
                </div>
            `;

            fetch(`/user/bookings/${id}/modal`)
                .then(response => response.text())
                .then(html => {
                    container.innerHTML = html;
                    const modal = container.querySelector('[id^="modal-"]');
                    modal.classList.remove('hidden');
                })
                .catch(error => {
                    container.innerHTML = '';
                    alert('Terjadi kesalahan saat memuat data.');
                });
        }
    </script>
</x-app-layout>
