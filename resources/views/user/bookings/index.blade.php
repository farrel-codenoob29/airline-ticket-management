<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tiket Saya') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container mx-auto p-6">
                @if ($bookings->isEmpty())
                    <p class="text-gray-500">Kamu belum melakukan booking apapun.</p>
                @else
                    <div class="grid md:grid-cols-2 gap-6">
                        @foreach ($bookings as $booking)
                            <div class="bg-white p-6 rounded-xl shadow-lg border flex flex-col justify-between">
                                <div>
                                    <h2 class="text-xl font-bold mb-2 text-indigo-600">
                                        {{ $booking->flight->airline->name }} - {{ $booking->flight->flight_code }}
                                    </h2>
                                    <p class="text-gray-600">
                                        {{ $booking->flight->fromAirport->city }}
                                        ({{ $booking->flight->fromAirport->code }})
                                        →
                                        {{ $booking->flight->toAirport->city }}
                                        ({{ $booking->flight->toAirport->code }})
                                    </p>
                                    <p class="text-sm text-black-500">
                                        <strong>Nama Penumpang : </strong>{{ $booking->passenger_name }}
                                    </p>
                                    <p class="text-sm text-gray-500 mt-1">
                                        <strong>Kelas:</strong>
                                        {{ ucfirst(str_replace('_', ' ', $booking->ticket_class)) }} |
                                        <strong>Seat:</strong> {{ $booking->seat_number ?? '-' }}
                                    </p>
                                    <p class="text-sm text-gray-500">
                                        <strong>Total Harga:</strong> Rp
                                        {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </p>

                                    <p class="text-sm mt-2">
                                        <strong>Status:</strong>
                                        @if ($booking->status == 'confirmed')
                                            <span class="text-green-600 font-bold">Confirmed</span>
                                        @elseif($booking->status == 'cancelled')
                                            <span class="text-red-600 font-bold">Ditolak / Cancelled</span>
                                        @elseif($booking->status == 'expired')
                                            <span class="text-red-600 font-bold">Expired / Kedaluwarsa</span>
                                        @elseif($booking->payment_status == 'waiting_payment')
                                            <span class="text-red-500 font-bold">Menunggu Pembayaran</span>
                                        @elseif($booking->payment_status == 'pending_verification')
                                            <span class="text-yellow-600 font-bold">Verifikasi Admin</span>
                                        @else
                                            <span class="text-gray-500">{{ ucfirst($booking->status) }}</span>
                                        @endif
                                    </p>
                                </div>

                                <div class="flex items-center justify-between mt-4">
                                    <button onclick="openModal({{ $booking->id }})"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                        Detail
                                    </button>

                                    @if ($booking->payment_status == 'waiting_payment')
                                        <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                                            class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded">
                                            Bayar Sekarang
                                        </a>
                                    @endif

                                    @if ($booking->status === 'pending' && $booking->payment_status == 'waiting_payment')
                                        <form action="{{ route('user.bookings.destroy', $booking->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin membatalkan tiket ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded">
                                                Batalkan
                                            </button>
                                        </form>
                                    @elseif(in_array($booking->status, ['cancelled', 'expired', 'rejected']))
                                        <form action="{{ route('user.bookings.destroy', $booking->id) }}"
                                            method="POST"
                                            onsubmit="return confirm('Hapus riwayat booking ini dari daftar?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>

                            {{-- Modal Loader (Removed loop) --}}
                            {{-- @include('user.bookings.modal.show', ['booking' => $booking]) --}}
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Container --}}
    <div id="modal-container"></div>

    {{-- Modal script --}}
    <script>
        function openModal(id) {
            // Show loading or just fetch
            const container = document.getElementById('modal-container');
            container.innerHTML = `
                <div id="loading-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
                    <div class="bg-white p-4 rounded-lg shadow-lg flex items-center space-x-3">
                        <svg class="animate-spin h-5 w-5 text-indigo-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span class="text-gray-700 font-medium">Memuat data terbaru...</span>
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
                    console.error('Error fetching modal:', error);
                    container.innerHTML = '';
                    alert('Gagal memuat detail tiket. Silakan coba lagi.');
                });
        }

        // Auto-refresh page every 60 seconds (relaxed from 30s since we now have dynamic modal)
        setTimeout(function() {
            window.location.reload();
        }, 60000);
    </script>
</x-app-layout>
