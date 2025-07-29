<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Penerbangan yang tersedia') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="container mx-auto p-6">
                @if ($flights->isEmpty())
                    <p class="text-gray-500">Tidak ada penerbangan yang tersedia.</p>
                @else
                    <div class="grid gap-6">
                        @foreach ($flights as $flight)
                            <div class="border p-4 rounded-lg shadow relative">
                                <h2 class="text-xl font-semibold">{{ $flight->airline }} - {{ $flight->flight_code }}
                                </h2>
                                <p><strong>Dari :</strong> {{ $flight->fromAirport->name }} -
                                    {{ $flight->fromAirport->city }} ({{ $flight->fromAirport->code }})
                                </p>
                                <p><strong>Ke :</strong> {{ $flight->toAirport->name }} - {{ $flight->toAirport->city }}
                                    ({{ $flight->toAirport->code }})
                                </p>
                                <p><strong>Tanggal Keberangkatan :</strong>
                                    {{ \Carbon\Carbon::parse($flight->departure_time)->format('d F Y') }}
                                </p>
                                <p><strong>Kapasitas :</strong> {{ $flight->capacity }}</p>

                                <!-- Tombol Beli Tiket -->
                                <button onclick="openModal({{ $flight->id }})"
                                    class="mt-4 inline-flex items-center justify-center px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg shadow hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out">
                                    Beli Tiket
                                </button>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @include('user.flights.modal.buytiket')

            @push('scripts')
                <script>
                    function openModal(flightId) {
                        const modal = document.getElementById('bookingModal');
                        const flightInput = document.getElementById('flight_id_modal');
                        const seatSelect = document.getElementById('seat_number');

                        // Pastikan elemen yang dibutuhkan ada
                        if (!modal || !flightInput || !seatSelect) {
                            console.error("Elemen modal atau input tidak ditemukan.");
                            return;
                        }

                        // Isi ID penerbangan ke input hidden
                        flightInput.value = flightId;

                        // Tampilkan modal
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');

                        // Kosongkan dropdown seat terlebih dahulu
                        seatSelect.innerHTML = '<option value="">Loading...</option>';

                        // Ambil kursi kosong dari API
                        fetch(`/user/bookings/available-seats/${flightId}`)
                            .then(response => response.json())
                            .then(data => {
                                // Bersihkan option sebelumnya
                                seatSelect.innerHTML = '';

                                if (data.length === 0) {
                                    const option = document.createElement('option');
                                    option.text = 'Tidak ada kursi tersedia';
                                    option.disabled = true;
                                    seatSelect.add(option);
                                    return;
                                }

                                // Tambahkan semua kursi yang tersedia
                                data.forEach(seat => {
                                    const option = document.createElement('option');
                                    option.value = seat;
                                    option.text = seat;
                                    seatSelect.add(option);
                                });
                            })
                            .catch(error => {
                                console.error("Gagal memuat kursi kosong:", error);
                                seatSelect.innerHTML = '<option value="">Gagal memuat kursi</option>';
                            });
                    }

                    function closeModal() {
                        document.getElementById('bookingModal').classList.remove('flex');
                        document.getElementById('bookingModal').classList.add('hidden');
                        document.getElementById('passenger_name').value = '';
                    }
                </script>
            @endpush

        </div>
    </div>
</x-app-layout>
