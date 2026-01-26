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
                                    <h2 class="text-lg font-semibold">{{ $flight->airline->name }} -
                                        {{ $flight->flight_code }}
                                    </h2>
                                    <p class="text-sm text-gray-600">
                                        {{ $flight->fromAirport->city }} ({{ $flight->fromAirport->code }}) →
                                        {{ $flight->toAirport->city }} ({{ $flight->toAirport->code }}) | Total
                                        Kapasitas :
                                        {{ $flight->airline->total_capacity ?? '-' }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <!-- Tombol Show -->
                                    <button onclick="showFlightDetails({{ $flight->id }})"
                                        class="text-sm bg-gray-100 hover:bg-gray-200 px-3 py-1 rounded border text-gray-800">
                                        Show
                                    </button>

                                    <!-- Tombol Beli Tiket -->
                                    <button onclick="openBookingModal({{ $flight->id }})"
                                        class="bg-blue-600 hover:bg-blue-700 text-white text-sm px-4 py-2 rounded">
                                        Beli Tiket
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- @include('user.flights.modal.buytiket') --}}
            @include('user.flights.modal.show')
            @include('user.flights.modal.booking_stepper')


            @push('scripts')
                <script>
                    /*
                                                    let currentPage = 1;
                                                    let seatsPerPage = 30; // Show more seats per page
                                                    let allSeats = []; // Contains objects {code, class, available}
                                                    let currentClass = 'economy';
                                                    let capacities = {};

                                                    function openModal(flightId) {
                                                        const modal = document.getElementById('bookingModal');
                                                        const flightInput = document.getElementById('flight_id_modal');
                                                        const seatInput = document.getElementById('seat_number_input');
                                                        const seatLayout = document.getElementById('seat-layout');
                                                        const selectedSeatText = document.getElementById('selected-seat-text');
                                                        const ticketClassSelect = document.getElementById('ticket_class');

                                                        flightInput.value = flightId;
                                                        seatInput.value = '';
                                                        selectedSeatText.innerText = 'Belum ada kursi dipilih.';
                                                        seatLayout.innerHTML = '<p class="text-sm text-gray-400 col-span-6">Loading...</p>';
                                                        modal.classList.remove('hidden');
                                                        modal.classList.add('flex');

                                                        // Reset selection
                                                        if (ticketClassSelect) {
                                                            ticketClassSelect.value = 'economy';
                                                            currentClass = 'economy';
                                                        }

                                                        currentPage = 1;

                                                        fetch(`/user/bookings/available-seats/${flightId}`)
                                                            .then(response => response.json())
                                                            .then(data => {
                                                                allSeats = data.seats;
                                                                capacities = data.capacities;
                                                                renderSeatPage();
                                                                updateCapacityInfo();
                                                            })
                                                            .catch(error => {
                                                                console.error("Gagal memuat kursi kosong:", error);
                                                                seatLayout.innerHTML = '<p class="text-sm text-red-500 col-span-6">Gagal memuat kursi</p>';
                                                            });
                                                    }

                                                    // Listener for class change
                                                    document.getElementById('ticket_class')?.addEventListener('change', function(e) {
                                                        currentClass = e.target.value;
                                                        currentPage = 1;
                                                        seatInput = document.getElementById('seat_number_input');
                                                        seatInput.value = ''; // Reset seat selection on class change
                                                        document.getElementById('selected-seat-text').innerText = 'Belum ada kursi dipilih.';
                                                        renderSeatPage();
                                                        updateCapacityInfo();
                                                    });

                                                    function updateCapacityInfo() {
                                                        const infoDiv = document.getElementById('seat-capacity-info');
                                                        if (infoDiv && capacities[currentClass] !== undefined) {
                                                            // Hitung kursi yang tersedia untuk kelas ini
                                                            const availableCount = allSeats.filter(s => s.class === currentClass && s.available).length;
                                                            infoDiv.innerText =
                                                                `Sisa Kursi ${currentClass.replace('_', ' ').toUpperCase()}: ${availableCount} dari ${capacities[currentClass]}`;
                                                        }
                                                    }

                                                    function renderSeatPage() {
                                                        const seatLayout = document.getElementById('seat-layout');
                                                        const pageIndicator = document.getElementById('seatPageIndicator');
                                                        const seatInput = document.getElementById('seat_number_input');
                                                        const selectedSeatText = document.getElementById('selected-seat-text');

                                                        seatLayout.innerHTML = '';

                                                        // Filter seats by class
                                                        const filteredSeats = allSeats.filter(s => s.class === currentClass);

                                                        if (filteredSeats.length === 0) {
                                                            seatLayout.innerHTML = '<p class="text-sm text-gray-500 col-span-6">Tidak ada kursi untuk kelas ini.</p>';
                                                            pageIndicator.innerText = '';
                                                            document.getElementById('prevPageBtn').disabled = true;
                                                            document.getElementById('nextPageBtn').disabled = true;
                                                            return;
                                                        }

                                                        const totalPages = Math.ceil(filteredSeats.length / seatsPerPage);
                                                        const start = (currentPage - 1) * seatsPerPage;
                                                        const end = Math.min(start + seatsPerPage, filteredSeats.length);
                                                        const seatsToShow = filteredSeats.slice(start, end);

                                                        seatsToShow.forEach(seat => {
                                                            const seatBtn = document.createElement('button');
                                                            seatBtn.type = 'button';
                                                            seatBtn.innerText = seat.code;

                                                            let colorClass = 'bg-gray-300 cursor-not-allowed';
                                                            if (seat.available) {
                                                                if (seat.class === 'first_class') colorClass =
                                                                    'bg-purple-100 hover:bg-purple-200 text-purple-700 border-purple-300';
                                                                else if (seat.class === 'business') colorClass =
                                                                    'bg-blue-100 hover:bg-blue-200 text-blue-700 border-blue-300';
                                                                else colorClass = 'bg-green-100 hover:bg-green-200 text-green-700 border-green-300';
                                                            }

                                                            seatBtn.className = `text-sm rounded w-10 h-10 border font-semibold mx-1 my-1 ${colorClass}`;
                                                            seatBtn.disabled = !seat.available;

                                                            if (seat.available) {
                                                                seatBtn.addEventListener('click', () => {
                                                                    seatInput.value = seat.code;
                                                                    selectedSeatText.innerText =
                                                                        `Kursi terpilih: ${seat.code} (${seat.class.replace('_', ' ')})`;

                                                                    document.querySelectorAll('#seat-layout button').forEach(btn => {
                                                                        if (!btn.disabled) btn.classList.remove('ring', 'ring-2',
                                                                            'ring-offset-1', 'ring-black');
                                                                    });

                                                                    seatBtn.classList.add('ring', 'ring-2', 'ring-offset-1', 'ring-black');
                                                                });
                                                            }
                                                            seatLayout.appendChild(seatBtn);
                                                        });

                                                        pageIndicator.innerText = `Halaman ${currentPage} dari ${totalPages}`;
                                                        document.getElementById('prevPageBtn').disabled = currentPage === 1;
                                                        document.getElementById('nextPageBtn').disabled = currentPage === totalPages;
                                                    }

                                                    function changeSeatPage(direction) {
                                                        const filteredSeats = allSeats.filter(s => s.class === currentClass);
                                                        const totalPages = Math.ceil(filteredSeats.length / seatsPerPage);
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
                                */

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
                                            <p class="font-semibold">Total Kapasitas</p>
                                            <p>${flight.capacity} kursi</p>
                                        </div>
                                         <div>
                                            <p class="font-semibold">Kelas Tersedia</p>
                                            <ul class="list-disc pl-4">
                                                ${flight.airline_capacities.economy > 0 ? `<li>Economi: ${flight.airline_capacities.economy} Kursi</li>` : ''}
                                                ${flight.airline_capacities.business > 0 ? `<li>Business: ${flight.airline_capacities.business} Kursi</li>` : ''}
                                                ${flight.airline_capacities.first_class > 0 ? `<li>First Class: ${flight.airline_capacities.first_class} Kursi</li>` : ''}
                                            </ul>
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
