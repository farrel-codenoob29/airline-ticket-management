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
                                        <span
                                            class="@if ($booking->status == 'confirmed') text-green-600 @elseif($booking->status == 'cancelled') text-red-600 @else text-yellow-600 @endif">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </p>
                                </div>

                                <div class="flex items-center justify-between mt-4">
                                    <button onclick="openModal({{ $booking->id }})"
                                        class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                                        Detail
                                    </button>

                                    @if ($booking->status === 'pending')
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
                                    @endif
                                </div>
                            </div>

                            {{-- Modal (dimasukkan di bawah setiap item atau bisa di akhir halaman) --}}
                            @include('user.bookings.modal.show', ['booking' => $booking])
                        @endforeach
                    </div>
                @endif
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
