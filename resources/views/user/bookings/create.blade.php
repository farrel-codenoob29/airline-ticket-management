<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Booking Tiket') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <!-- Flight Info Header -->
                    <div class="mb-8 border-b pb-4">
                        <h3 class="text-lg font-bold text-indigo-600">{{ $flight->airline->name }}
                            ({{ $flight->flight_code }})</h3>
                        <div class="flex flex-col md:flex-row md:justify-between mt-2 text-sm text-gray-600">
                            <div>
                                <span class="font-semibold">{{ $flight->fromAirport->city }}
                                    ({{ $flight->fromAirport->code }})</span>
                                <span class="mx-2">→</span>
                                <span class="font-semibold">{{ $flight->toAirport->city }}
                                    ({{ $flight->toAirport->code }})</span>
                            </div>
                            <div class="mt-2 md:mt-0">
                                {{ \Carbon\Carbon::parse($flight->departure_time)->translatedFormat('d F Y, H:i') }}
                            </div>
                        </div>
                    </div>

                    <form id="bookingForm" action="{{ route('user.bookings.preview') }}" method="POST">
                        @csrf
                        <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                        <input type="hidden" name="selected_seats" id="selected_seats_input">

                        <!-- Step 1: Configuration -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                            <!-- Ticket Class -->
                            <div>
                                <label for="ticket_class" class="block text-sm font-medium text-gray-700">Pilih Kelas
                                    Tiket</label>
                                <select id="ticket_class" name="ticket_class"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                    <option value="" disabled selected>Pilih Tier Class</option>
                                    @if ($flight->airline->capacity_economy > 0)
                                        <option value="economy">Economy</option>
                                    @endif
                                    @if ($flight->airline->capacity_business > 0)
                                        <option value="business">Business</option>
                                    @endif
                                    @if ($flight->airline->capacity_first_class > 0)
                                        <option value="first_class">First Class</option>
                                    @endif
                                </select>
                            </div>

                            <!-- Passenger Count -->
                            <div>
                                <label for="passenger_count" class="block text-sm font-medium text-gray-700">Jumlah
                                    Penumpang</label>
                                <input type="number" id="passenger_count" name="passenger_count" min="1"
                                    max="5" value="1"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required>
                                <p class="text-xs text-gray-500 mt-1">Maksimal 5 penumpang per transaksi. Kalau mau
                                    lebih dari 5 penumpang, tolong buat sesi beli tiket lagi.</p>
                            </div>
                        </div>

                        <!-- Step 2: Seat Selection (Hidden initially) -->
                        <div id="seat_selection_section" class="hidden mb-8">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Pilih Kursi <span id="seat_instruction"
                                    class="text-sm font-normal text-gray-500">(Pilih 1 kursi)</span></h4>

                            <!-- Capacity Info -->
                            <p id="capacity_info" class="text-sm text-indigo-600 mb-2"></p>

                            <!-- Seat Map -->
                            <div id="seat_layout_container"
                                class="border rounded-lg p-4 bg-gray-50 flex justify-center overflow-x-auto min-h-[200px]">
                                <p class="text-gray-400 self-center">Silakan pilih kelas tiket terlebih dahulu.</p>
                            </div>
                            <!-- Legend -->
                            <div class="flex gap-4 mt-2 justify-center text-xs text-gray-600">
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-gray-100 border mr-1"></div> Tersedia
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-indigo-500 border mr-1"></div> Dipilih
                                </div>
                                <div class="flex items-center">
                                    <div class="w-4 h-4 bg-red-200 border mr-1"></div> Terisi
                                </div>
                            </div>
                            <div id="selected_seats_display" class="mt-2 font-semibold text-indigo-700 h-6"></div>
                        </div>


                        <!-- Step 3: Passenger Details (Dynamic) -->
                        <div id="passenger_details_section" class="hidden mb-8">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Detail Penumpang</h4>
                            <div id="passenger_forms_container" class="space-y-4">
                                <!-- Forms will be injected here -->
                            </div>
                        </div>

                        <!-- Step 4: Contact Details -->
                        <div id="contact_details_section" class="hidden mb-8 border-t pt-6">
                            <h4 class="text-md font-semibold text-gray-800 mb-4">Kontak Pemesan</h4>
                            <div>
                                <label for="passenger_email" class="block text-sm font-medium text-gray-700">Email
                                    (untuk E-Tiket & Notifikasi)</label>
                                <input type="email" id="passenger_email" name="passenger_email"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    required placeholder="contoh@email.com">
                            </div>
                        </div>


                        <!-- Submit -->
                        <div class="flex justify-end">
                            <button type="submit" id="submit_btn"
                                class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-semibold hover:bg-indigo-700 transition disabled:opacity-50 disabled:cursor-not-allowed"
                                disabled>
                                Lanjut ke Ringkasan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const flightId = {{ $flight->id }};
                const classSelect = document.getElementById('ticket_class');
                const passengerInput = document.getElementById('passenger_count');
                const seatSection = document.getElementById('seat_selection_section');
                const layoutContainer = document.getElementById('seat_layout_container');
                const seatInstruction = document.getElementById('seat_instruction');
                const warningDisplay = document.getElementById('selected_seats_display');
                const passengerSection = document.getElementById('passenger_details_section');
                const passengerContainer = document.getElementById('passenger_forms_container');
                const contactSection = document.getElementById('contact_details_section');
                const submitBtn = document.getElementById('submit_btn');
                const seatsInputHidden = document.getElementById('selected_seats_input');
                const capacityInfo = document.getElementById('capacity_info');

                let allSeats = [];
                let currentClass = '';
                let selectedSeats = [];
                let capacities = {};

                // Fetch seats
                function fetchSeats() {
                    return fetch(`/user/bookings/available-seats/${flightId}`)
                        .then(response => response.json())
                        .then(data => {
                            allSeats = data.seats;
                            capacities = data.capacities;
                            renderSeatMap();
                        });
                }

                // Initialization
                fetchSeats();

                // Event Listeners
                classSelect.addEventListener('change', updateUI);
                passengerInput.addEventListener('input', updateUI);

                function updateUI() {
                    currentClass = classSelect.value;
                    const passengerCount = parseInt(passengerInput.value) || 1;

                    if (currentClass) {
                        seatSection.classList.remove('hidden');
                        passengerSection.classList.remove('hidden');
                        contactSection.classList.remove('hidden');
                        seatInstruction.innerText = `(Pilih ${passengerCount} kursi)`;

                        // Reset selections if class changes? Maybe safer.
                        // But if just counting changes, keep valid ones?
                        // For simplicity, let's keep valid ones or reset if straightforward
                        // Let's just re-render map and handle validation
                        renderSeatMap();
                        renderPassengerForms(passengerCount);
                        updateSubmitButton();

                        // Capacity info
                        if (capacities[currentClass] !== undefined) {
                            // Real-time calculation of available seats
                            const availableCount = allSeats.filter(s => s.class === currentClass && s.available).length;
                            capacityInfo.innerText =
                                `Sisa Kursi ${currentClass.replace('_', ' ').toUpperCase()}: ${availableCount}`;
                        }
                    }
                }

                let currentPage = 1;
                let seatsPerPage = 30; // 5 Rows (6 cols)

                function renderSeatMap() {
                    layoutContainer.innerHTML = '';
                    const filteredSeats = allSeats.filter(s => s.class === currentClass);

                    if (filteredSeats.length === 0) {
                        layoutContainer.innerHTML =
                            '<p class="text-red-500 self-center">Tidak ada kursi tersedia untuk kelas ini.</p>';
                        return;
                    }

                    const totalPages = Math.ceil(filteredSeats.length / seatsPerPage);
                    const start = (currentPage - 1) * seatsPerPage;
                    const end = Math.min(start + seatsPerPage, filteredSeats.length);
                    const seatsToShow = filteredSeats.slice(start, end);

                    const controls = document.createElement('div');
                    controls.className = "flex justify-between w-full mb-2 px-2";
                    controls.innerHTML = `
                        <button type="button" class="text-xs bg-gray-200 px-2 py-1 rounded disabled:opacity-50" ${currentPage === 1 ? 'disabled' : ''} onclick="changePage(-1)">Prev</button>
                        <span class="text-xs text-gray-500">Page ${currentPage}/${totalPages}</span>
                        <button type="button" class="text-xs bg-gray-200 px-2 py-1 rounded disabled:opacity-50" ${currentPage === totalPages ? 'disabled' : ''} onclick="changePage(1)">Next</button>
                    `;

                    // Bind click events for pagination manually to avoid global scope issues or use closure
                    controls.querySelector('button:first-child').onclick = () => changePage(-1);
                    controls.querySelector('button:last-child').onclick = () => changePage(1);

                    const grid = document.createElement('div');
                    grid.className = 'grid grid-cols-6 gap-2'; // Assuming 6 cols like before

                    seatsToShow.forEach(seat => {
                        const btn = document.createElement('button');
                        btn.type = 'button';
                        btn.innerText = seat.code;
                        const isSelected = selectedSeats.includes(seat.code);

                        let baseClass = "w-10 h-10 rounded text-sm font-bold border transition ";
                        if (!seat.available) {
                            baseClass += "bg-red-200 text-red-500 cursor-not-allowed";
                            btn.disabled = true;
                        } else if (isSelected) {
                            baseClass +=
                                "bg-indigo-600 text-white border-indigo-700 shadow-md transform scale-105";
                        } else {
                            // Class specific colors for available seats
                            if (seat.class === 'first_class') baseClass +=
                                'bg-purple-100 hover:bg-purple-200 text-purple-700 border-purple-300';
                            else if (seat.class === 'business') baseClass +=
                                'bg-blue-100 hover:bg-blue-200 text-blue-700 border-blue-300';
                            else baseClass += 'bg-green-100 hover:bg-green-200 text-green-700 border-green-300';
                        }

                        btn.className = baseClass;
                        btn.onclick = () => toggleSeat(seat.code);
                        grid.appendChild(btn);
                    });

                    const wrapper = document.createElement('div');
                    wrapper.className = "flex flex-col w-full";
                    wrapper.appendChild(controls);
                    wrapper.appendChild(grid);

                    layoutContainer.appendChild(wrapper);
                }

                function changePage(delta) {
                    const filteredSeats = allSeats.filter(s => s.class === currentClass);
                    const totalPages = Math.ceil(filteredSeats.length / seatsPerPage);
                    currentPage = Math.max(1, Math.min(currentPage + delta, totalPages));
                    renderSeatMap();
                }

                function toggleSeat(seatCode) {
                    const passengerCount = parseInt(passengerInput.value) || 1;

                    if (selectedSeats.includes(seatCode)) {
                        selectedSeats = selectedSeats.filter(s => s !== seatCode);
                    } else {
                        if (selectedSeats.length < passengerCount) {
                            selectedSeats.push(seatCode);
                        } else {
                            // Maybe replace the last one or just alert?
                            // Let's replace the oldest selection? Or block.
                            // User usually wants to just click valid number.
                            // Let's alert simpler.
                            alert(`Anda hanya dapat memilih ${passengerCount} kursi.`);
                            return;
                        }
                    }

                    seatsInputHidden.value = JSON.stringify(selectedSeats);
                    warningDisplay.innerText = selectedSeats.length > 0 ? `Kursi Dipilih: ${selectedSeats.join(', ')}` :
                        '';
                    renderSeatMap();
                    updateSubmitButton();
                }

                function renderPassengerForms(count) {
                    // Determine how many forms we need.
                    // We should preserve entered data if possible, but simplest is to just re-generate or hide/show.
                    // Or just clear innerHTML and rebuild.

                    // Let's just rebuild to be safe, but maybe keeping data is nice. 
                    // For MVP, rebuild is fine, but lets try to save values? Too complex for JS-only right now without framework.
                    // Just use existing children length.

                    const existingForms = passengerContainer.children.length;

                    if (count > existingForms) {
                        for (let i = existingForms; i < count; i++) {
                            const div = document.createElement('div');
                            div.className = "border p-4 rounded bg-gray-50";
                            div.innerHTML = `
                            <h5 class="text-sm font-semibold text-gray-700 mb-2">Penumpang ${i + 1}</h5>
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="md:col-span-1">
                                    <label class="block text-xs font-medium text-gray-600">Title</label>
                                    <select name="passengers[${i}][title]" class="mt-1 block w-full text-sm rounded-md border-gray-300" required>
                                        <option value="Tuan">Tuan</option>
                                        <option value="Nyonya">Nyonya</option>
                                    </select>
                                </div>
                                <div class="md:col-span-3">
                                    <label class="block text-xs font-medium text-gray-600">Nama Lengkap</label>
                                    <input type="text" name="passengers[${i}][name]" class="mt-1 block w-full text-sm rounded-md border-gray-300" required placeholder="Sesuai KTP/Paspor">
                                </div>
                            </div>
                        `;
                            passengerContainer.appendChild(div);
                        }
                    } else if (count < existingForms) {
                        // Remove excess
                        while (passengerContainer.children.length > count) {
                            passengerContainer.removeChild(passengerContainer.lastChild);
                        }
                    }
                }

                function updateSubmitButton() {
                    const passengerCount = parseInt(passengerInput.value) || 1;
                    const isSeatsValid = selectedSeats.length === passengerCount;
                    submitBtn.disabled = !isSeatsValid || !currentClass;

                    if (!isSeatsValid && currentClass) {
                        submitBtn.innerText = `Pilih ${passengerCount - selectedSeats.length} Kursi Lagi`;
                    } else {
                        submitBtn.innerText = 'Lanjut ke Ringkasan';
                    }
                }
            });
        </script>
    @endpush
</x-app-layout>
