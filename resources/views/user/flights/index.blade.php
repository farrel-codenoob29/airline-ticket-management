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
                            <div class="flex justify-between items-center border rounded-lg shadow p-4 bg-white">
                                <div>
                                    <h2 class="text-lg font-semibold">{{ $flight->airline }} - {{ $flight->flight_code }}
                                    </h2>
                                    <p class="text-sm text-gray-600">
                                        {{ $flight->fromAirport->city }} ({{ $flight->fromAirport->code }}) →
                                        {{ $flight->toAirport->city }} ({{ $flight->toAirport->code }}) | Kapasitas :
                                        {{ $flight->capacity }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <!-- Tombol Show -->
                                    <button onclick="showFlightDetails({{ $flight->id }})"
                                        class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded border text-gray-800">
                                        Show
                                    </button>

                                    <!-- Tombol Beli Tiket -->
                                    <button onclick="openModal({{ $flight->id }})"
                                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                                        Beli Tiket
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @include('user.flights.modal.buytiket')
            @include('user.flights.modal.show')


            @push('scripts')
                <script>
                    let currentPage = 1;
                    let bookedSeats = [];
                    let seatsPerPage = 5;
                    let availableSeats = [];

                    function openModal(flightId) {
                        const modal = document.getElementById('bookingModal');
                        const flightInput = document.getElementById('flight_id_modal');
                        const seatInput = document.getElementById('seat_number_input');
                        const seatLayout = document.getElementById('seat-layout');
                        const selectedSeatText = document.getElementById('selected-seat-text');

                        flightInput.value = flightId;
                        seatInput.value = '';
                        selectedSeatText.innerText = 'Belum ada kursi dipilih.';
                        seatLayout.innerHTML = '<p class="text-sm text-gray-400 col-span-6">Loading...</p>';
                        modal.classList.remove('hidden');
                        modal.classList.add('flex');

                        currentPage = 1; // reset page saat buka modal baru

                        fetch(`/user/bookings/available-seats/${flightId}`)
                            .then(response => response.json())
                            .then(data => {
                                availableSeats = data.available;
                                bookedSeats = data.all.filter(seat => !data.available.includes(seat));
                                allSeats = data.all;
                                renderSeatPage();
                            })
                            .catch(error => {
                                console.error("Gagal memuat kursi kosong:", error);
                                seatLayout.innerHTML = '<p class="text-sm text-red-500 col-span-6">Gagal memuat kursi</p>';
                            });
                    }

                    function renderSeatPage() {
                        const seatLayout = document.getElementById('seat-layout');
                        const pageIndicator = document.getElementById('seatPageIndicator');
                        const seatInput = document.getElementById('seat_number_input');
                        const selectedSeatText = document.getElementById('selected-seat-text');

                        seatLayout.innerHTML = '';

                        const allSeatLetters = ['A', 'B', 'C', 'D', 'E', 'F'];
                        const seatsPerRow = allSeatLetters.length;
                        const totalRows = Math.ceil(allSeats.length / seatsPerRow);

                        const totalPages = Math.ceil(totalRows / seatsPerPage);
                        const startRow = (currentPage - 1) * seatsPerPage + 1;
                        const endRow = Math.min(currentPage * seatsPerPage, totalRows);

                        for (let row = startRow; row <= endRow; row++) {
                            for (let col of allSeatLetters) {
                                const seatCode = col + row;
                                if (!allSeats.includes(seatCode)) continue; // skip jika melebihi kapasitas

                                const isAvailable = availableSeats.includes(seatCode);
                                const seatBtn = document.createElement('button');
                                seatBtn.type = 'button';
                                seatBtn.innerText = seatCode;

                                seatBtn.className = 'text-sm rounded w-10 h-10 border font-semibold mx-1 my-1 ' +
                                    (isAvailable ? 'bg-green-100 hover:bg-green-200' : 'bg-gray-300 cursor-not-allowed');

                                seatBtn.disabled = !isAvailable;

                                if (isAvailable) {
                                    seatBtn.addEventListener('click', () => {
                                        seatInput.value = seatCode;
                                        selectedSeatText.innerText = `Kursi terpilih: ${seatCode}`;

                                        document.querySelectorAll('#seat-layout button').forEach(btn => {
                                            if (!btn.disabled) btn.classList.remove('ring', 'ring-blue-500');
                                        });

                                        seatBtn.classList.add('ring', 'ring-blue-500');
                                    });
                                }

                                seatLayout.appendChild(seatBtn);
                            }
                        }

                        pageIndicator.innerText = `Halaman ${currentPage} dari ${totalPages}`;
                        document.getElementById('prevPageBtn').disabled = currentPage === 1;
                        document.getElementById('nextPageBtn').disabled = currentPage === totalPages;
                    }


                    function changeSeatPage(direction) {
                        const maxRow = Math.max(...availableSeats.map(seat => parseInt(seat.slice(1)))) || 1;
                        const totalPages = Math.ceil(maxRow / seatsPerPage);

                        currentPage = Math.max(1, Math.min(currentPage + direction, totalPages));
                        renderSeatPage();
                    }

                    function closeModal() {
                        document.getElementById('bookingModal').classList.remove('flex');
                        document.getElementById('bookingModal').classList.add('hidden');
                        document.getElementById('passenger_name').value = '';
                        document.getElementById('seat_number_input').value = '';
                        document.getElementById('seat-layout').innerHTML = '';
                        document.getElementById('selected-seat-text').innerText = '';
                    }

                    function showFlightDetails(flightId) {
                        const modal = document.getElementById('flightModal');
                        const detailsContainer = document.getElementById('flightDetails');

                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        detailsContainer.innerHTML = `<p class="text-sm text-gray-400">Memuat data...</p>`;

                        fetch(`/user/flights/${flightId}`)
                            .then(response => response.json())
                            .then(flight => {
                                detailsContainer.innerHTML = `
                                    <div class="bg-white rounded-xl shadow-lg p-6 border border-gray-200">
                                        <div class="flex justify-between items-center mb-4">
                                        <h2 class="text-xl font-bold text-gray-800">${flight.airline}</h2>
                                        <span class="text-sm text-gray-500">${flight.flight_code}</span>
                                        </div>
                                        <div class="border-t border-dashed border-gray-300 my-4"></div>

                                        <div class="grid grid-cols-2 gap-4 text-sm text-gray-700">
                                        <div>
                                            <p class="font-semibold">Dari</p>
                                            <p>${flight.from_airport.name} (${flight.from_airport.code})</p>
                                        </div>
                                        <div>
                                            <p class="font-semibold">Tujuan</p>
                                            <p>${flight.to_airport.name} (${flight.to_airport.code})</p>
                                        </div>

                                        <div>
                                            <p class="font-semibold">Tanggal Berangkat</p>
                                            <p>${flight.departure_date}</p>
                                        </div>
                                        <div>
                                            <p class="font-semibold">Jam Berangkat</p>
                                            <p>${flight.departure_time}</p>
                                        </div>

                                        <div>
                                            <p class="font-semibold">Tanggal Tiba</p>
                                            <p>${flight.arrival_date}</p>
                                        </div>
                                        <div>
                                            <p class="font-semibold">Jam Tiba</p>
                                            <p>${flight.arrival_time}</p>
                                        </div>

                                        <div>
                                            <p class="font-semibold">Kapasitas Kursi</p>
                                            <p>${flight.capacity} kursi</p>
                                        </div>
                                        </div>

                                        <div class="border-t border-dashed border-gray-300 my-4"></div>
                                        <div class="text-center text-xs text-gray-400">
                                        By Grahaket | Book Your Plane Ticket Online
                                        </div>
                                    </div>
                                    `;
                            })
                            .catch(() => {
                                detailsContainer.innerHTML = `<p class="text-sm text-red-500">Gagal memuat data penerbangan.</p>`;
                            });
                    }

                    function closeFlightModal() {
                        const modal = document.getElementById('flightModal');
                        modal.classList.remove('flex');
                        modal.classList.add('hidden');
                    }
                </script>
            @endpush

        </div>
    </div>
</x-app-layout>
