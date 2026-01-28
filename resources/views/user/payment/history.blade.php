<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Riwayat Pembayaran</h2>
                <p class="text-gray-500 mt-2">Daftar semua transaksi yang pernah Anda lakukan.</p>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-200 overflow-hidden">
                @if ($bookings->isEmpty())
                    <div class="flex flex-col items-center justify-center p-16 text-center">
                        <div class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mb-6">
                            <svg class="w-12 h-12 text-indigo-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 mb-2">Belum ada riwayat transaksi</h3>
                        <p class="text-gray-500 max-w-md mx-auto mb-8">Anda belum melakukan pembayaran apapun. Mulailah
                            perjalanan Anda dengan memesan tiket penerbangan.</p>
                        <a href="{{ route('user.flights.index') }}"
                            class="inline-flex items-center px-6 py-3 border border-transparent text-base font-medium rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 shadow-sm transition-colors">
                            Cari Penerbangan &rarr;
                        </a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Booking Code</th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Penerbangan</th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Tanggal</th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Metode</th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Total</th>
                                    <th scope="col"
                                        class="px-6 py-4 text-left text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Status</th>
                                    <th scope="col"
                                        class="px-6 py-4 text-right text-xs font-bold text-gray-500 uppercase tracking-wider">
                                        Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach ($bookings as $booking)
                                    <tr class="hover:bg-gray-50 transition-colors duration-150">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span
                                                class="font-mono font-bold text-indigo-600 bg-indigo-50 px-2 py-1 rounded text-sm">{{ $booking->booking_code }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="flex flex-col">
                                                <span
                                                    class="font-bold text-gray-900">{{ $booking->flight->airline->name }}</span>
                                                <span
                                                    class="text-xs text-gray-500 mt-0.5">{{ $booking->flight->fromAirport->city }}
                                                    &rarr; {{ $booking->flight->toAirport->city }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $booking->created_at->format('d M Y') }}
                                            <span
                                                class="block text-xs text-gray-400">{{ $booking->created_at->format('H:i') }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                            @if ($booking->payment_method == 'retail')
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                                        </path>
                                                    </svg>
                                                    Gerai Retail
                                                </div>
                                            @elseif($booking->payment_method == 'transfer_bank')
                                                <div class="flex items-center">
                                                    <svg class="w-4 h-4 text-gray-400 mr-2" fill="none"
                                                        stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z">
                                                        </path>
                                                    </svg>
                                                    Transfer Bank
                                                </div>
                                            @else
                                                <span class="text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <span class="font-bold text-gray-900">Rp
                                                {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @php
                                                $status = $booking->payment_status;
                                                $badgeClass = match ($status) {
                                                    'paid' => 'bg-green-100 text-green-700 ring-green-600/20',
                                                    'pending_verification'
                                                        => 'bg-blue-100 text-blue-700 ring-blue-600/20',
                                                    'waiting_payment'
                                                        => 'bg-orange-100 text-orange-700 ring-orange-600/20',
                                                    'expired' => 'bg-gray-100 text-gray-700 ring-gray-600/20',
                                                    default => 'bg-gray-100 text-gray-600 ring-gray-500/10',
                                                };

                                                // Override if main status is cancelled or confirmed
                                                if ($booking->status == 'cancelled') {
                                                    $status = 'cancelled';
                                                    $badgeClass = 'bg-red-100 text-red-700 ring-red-600/20';
                                                } elseif ($booking->status == 'confirmed') {
                                                    $status = 'paid';
                                                    $badgeClass = 'bg-green-100 text-green-700 ring-green-600/20';
                                                }
                                            @endphp
                                            <span
                                                class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium ring-1 ring-inset {{ $badgeClass }}">
                                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            @if ($booking->payment_status == 'waiting_payment' && $booking->status != 'cancelled')
                                                <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                                                    class="inline-flex items-center justify-center px-4 py-1.5 border border-transparent text-sm font-medium rounded-lg text-white bg-orange-600 hover:bg-orange-700 transition-colors shadow-sm">
                                                    Bayar
                                                </a>
                                            @else
                                                <button onclick="openModal({{ $booking->id }})"
                                                    class="text-indigo-600 hover:text-indigo-900 font-bold hover:bg-indigo-50 px-3 py-1.5 rounded-lg transition-colors">
                                                    Detail
                                                </button>
                                            @endif
                                        </td>
                                        {{-- Modal --}}
                                        @include('user.bookings.modal.show', ['booking' => $booking])
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal script (reusing the same logic if needed, or keeping it separate if modal format differs) --}}
    {{-- Note: The included modal 'user.bookings.modal.show' likely expects 'modal-{id}' structure. --}}
    {{-- If the modal file is the same as bookings index, we need to ensure the JS works. --}}
    {{-- Based on previous file, it used simple hidden toggle. --}}

    <script>
        function openModal(id) {
            const modal = document.getElementById('modal-' + id);
            if (modal) modal.classList.remove('hidden');
        }

        function closeModal(id) {
            const modal = document.getElementById('modal-' + id);
            if (modal) modal.classList.add('hidden');
        }
    </script>
</x-app-layout>
