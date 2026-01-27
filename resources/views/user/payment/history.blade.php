<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Riwayat Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-6 shadow-sm rounded-lg border border-gray-200">

                @if ($bookings->isEmpty())
                    <div class="text-center py-8">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Belum ada riwayat transaksi</h3>
                        <p class="text-gray-500 mt-1">Lakukan pemesanan tiket penerbangan Anda sekarang.</p>
                        <a href="{{ route('user.flights.index') }}"
                            class="inline-block mt-4 text-indigo-600 hover:text-indigo-800 font-semibold">Cari
                            Penerbangan &rarr;</a>
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-sm text-gray-600">
                            <thead class="bg-gray-50 text-gray-800 uppercase font-bold text-xs">
                                <tr>
                                    <th class="px-6 py-3">Booking Code</th>
                                    <th class="px-6 py-3">Penerbangan</th>
                                    <th class="px-6 py-3">Tanggal Booking</th>
                                    <th class="px-6 py-3">Metode Bayar</th>
                                    <th class="px-6 py-3">Total</th>
                                    <th class="px-6 py-3">Status Pembayaran</th>
                                    <th class="px-6 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                                @foreach ($bookings as $booking)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-6 py-4 font-mono font-bold">{{ $booking->booking_code }}</td>
                                        <td class="px-6 py-4">
                                            <p class="font-bold text-gray-900">{{ $booking->flight->airline->name }}</p>
                                            <span class="text-xs">{{ $booking->flight->fromAirport->city }} &rarr;
                                                {{ $booking->flight->toAirport->city }}</span>
                                        </td>
                                        <td class="px-6 py-4">{{ $booking->created_at->format('d M Y H:i') }}</td>
                                        <td class="px-6 py-4">
                                            @if ($booking->payment_method == 'retail')
                                                Gerai Retail
                                            @elseif($booking->payment_method == 'transfer_bank')
                                                Transfer Bank
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 font-bold text-gray-900">Rp
                                            {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                                        <td class="px-6 py-4">
                                            @php
                                                $status = $booking->payment_status;
                                                $badgeClass = match ($status) {
                                                    'paid' => 'bg-green-100 text-green-700',
                                                    'pending_verification' => 'bg-blue-100 text-blue-700',
                                                    'waiting_payment' => 'bg-yellow-100 text-yellow-700',
                                                    'expired' => 'bg-red-100 text-red-700',
                                                    default => 'bg-gray-100 text-gray-600',
                                                };

                                                // Override if main status is cancelled
                                                if ($booking->status == 'cancelled') {
                                                    $status = 'cancelled';
                                                    $badgeClass = 'bg-red-100 text-red-700';
                                                } elseif ($booking->status == 'confirmed') {
                                                    $status = 'paid';
                                                    $badgeClass = 'bg-green-100 text-green-700';
                                                }
                                            @endphp
                                            <span class="px-2 py-1 rounded text-xs font-bold {{ $badgeClass }}">
                                                {{ ucfirst(str_replace('_', ' ', $status)) }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4">
                                            @if ($booking->payment_status == 'waiting_payment' && $booking->status != 'cancelled')
                                                <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                                                    class="text-indigo-600 hover:text-indigo-900 font-bold text-xs">Bayar</a>
                                            @elseif($booking->payment_status == 'pending_verification')
                                                <button onclick="openModal({{ $booking->id }})"
                                                    class="text-blue-600 hover:text-blue-900 font-bold text-xs">
                                                    Detail
                                                </button>
                                            @else
                                                <button onclick="openModal({{ $booking->id }})"
                                                    class="text-gray-500 hover:text-gray-900 text-xs">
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
    </div>

    {{-- Modal script --}}
    <script>
        function openModal(id) {
            document.getElementById('modal-' + id).classList.remove('hidden');
        }

        function closeModal(id) {
            document.getElementById('modal-' + id).classList.add('hidden');
        }
    </script>
</x-app-layout>
