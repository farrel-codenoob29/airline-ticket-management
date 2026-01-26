<div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div
        class="bg-white w-full max-w-4xl mx-auto rounded-2xl shadow-xl overflow-hidden relative max-h-[90vh] flex flex-col">
        <!-- Header -->
        <div class="px-8 py-4 border-b flex justify-between items-center bg-gray-50">
            <div>
                <h2 class="text-xl font-bold text-indigo-600">Booking Tiket</h2>
                <p id="modal_flight_info" class="text-sm text-gray-500">Loading flight info...</p>
            </div>
            <button onclick="closeBookingModal()" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>

        <!-- Progress Bar -->
        <div class="bg-gray-100 h-2 w-full">
            <div id="progressBar" class="h-full bg-indigo-600 transition-all duration-300" style="width: 25%"></div>
        </div>

        <!-- Form Content (Scrollable) -->
        <div class="p-8 overflow-y-auto flex-1">
            <form id="bookingWizardForm" action="{{ route('user.bookings.store') }}" method="POST">
                @csrf
                <input type="hidden" name="flight_id" id="wizard_flight_id">
                <input type="hidden" name="selected_seats_json" id="wizard_selected_seats_input">
                <!-- JSON string for reference/js -->
                <!-- Hidden inputs for summary recreation if needed on server error, but usually we stay in modal or redirect -->

                <!-- Step 1: Configuration -->
                <div id="step1" class="step-content">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Langkah 1: Konfigurasi Pesanan</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Pilih Kelas Tiket</label>
                            <select id="wizard_ticket_class" name="ticket_class"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="" disabled selected>Pilih Tier Class</option>
                                <!-- Options populated by JS -->
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700">Jumlah Penumpang</label>
                            <input type="number" id="wizard_passenger_count" name="passengers_count_display"
                                min="1" max="5" value="1"
                                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <p class="text-xs text-gray-500 mt-1">Maksimal 5 penumpang per transaksi.</p>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Seat Selection -->
                <div id="step2" class="step-content hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Langkah 2: Pilih Kursi</h3>
                    <div class="flex justify-between items-center mb-2">
                        <span class="text-sm text-gray-600" id="wizard_seat_instruction"></span>
                        <span id="wizard_capacity_info" class="text-sm font-bold text-indigo-600"></span>
                    </div>

                    <div id="wizard_seat_layout"
                        class="border rounded-lg p-4 bg-gray-50 flex flex-col items-center min-h-[300px]">
                        <!-- Rendered by JS -->
                    </div>

                    <div class="flex gap-4 mt-4 justify-center text-xs text-gray-600">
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
                    <div id="wizard_selected_list" class="mt-2 text-center font-bold text-indigo-700 h-6"></div>
                </div>

                <!-- Step 3: Passenger Details -->
                <div id="step3" class="step-content hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Langkah 3: Data Penumpang & Kontak</h3>

                    <!-- Contact -->
                    <div class="bg-indigo-50 p-4 rounded mb-6 border border-indigo-100">
                        <label class="block text-sm font-bold text-indigo-700">Email Kontak (e-tiket)</label>
                        <input type="email" name="passenger_email"
                            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                            required placeholder="email@example.com">
                    </div>

                    <div id="wizard_passenger_forms_container" class="space-y-4">
                        <!-- Injected by JS -->
                    </div>
                </div>

                <!-- Step 4: Summary -->
                <div id="step4" class="step-content hidden">
                    <h3 class="text-lg font-bold text-gray-800 mb-4">Langkah 4: Ringkasan & Konfirmasi</h3>
                    <div class="bg-gray-50 p-6 rounded-lg border border-gray-200" id="wizard_summary_content">
                        <!-- Populated by JS -->
                    </div>
                </div>

            </form>
        </div>

        <!-- Footer Buttons -->
        <div class="bg-gray-50 px-8 py-4 border-t flex justify-between">
            <button type="button" id="prevBtn" onclick="changeStep(-1)"
                class="px-6 py-2 bg-gray-300 text-gray-700 rounded hover:bg-gray-400 disabled:opacity-50"
                disabled>Kembali</button>
            <button type="button" id="nextBtn" onclick="changeStep(1)"
                class="px-6 py-2 bg-indigo-600 text-white rounded hover:bg-indigo-700">Lanjut</button>
            <button type="submit" id="submitWizardBtn" form="bookingWizardForm"
                class="px-6 py-2 bg-green-600 text-white rounded hover:bg-green-700 hidden">Bayar Sekarang</button>
        </div>
    </div>
</div>

<script>
    let currentStep = 1;
    const totalSteps = 4;
    let wizardData = {
        flightId: null,
        flightData: null,
        passengers: 1,
        class: '',
        seats: [],
        passengerDetails: []
    };

    // Pagination for seats
    let seatPage = 1;
    const seatsPerPage = 30;

    function openBookingModal(flightId) {
        document.getElementById('bookingModal').classList.remove('hidden');
        document.getElementById('bookingModal').classList.add('flex');

        // Reset state
        currentStep = 1;
        wizardData = {
            flightId: flightId,
            flightData: null,
            passengers: 1,
            class: '',
            seats: [],
            passengerDetails: []
        };
        seatPage = 1;
        document.getElementById('bookingWizardForm').reset();
        document.getElementById('wizard_flight_id').value = flightId;
        document.getElementById('wizard_selected_seats_input').value = '';

        // Load Flight Data
        fetch(`/user/flights/${flightId}`)
            .then(res => res.json())
            .then(data => {
                wizardData.flightData = data;
                // Updated to use correct fields after controller fix
                document.getElementById('modal_flight_info').innerText =
                    `${data.airline} - ${data.flight_code} | ${data.from_airport.city} -> ${data.to_airport.city}`;

                // Populate Class Options Dynamic
                const classSelect = document.getElementById('wizard_ticket_class');
                classSelect.innerHTML = '<option value="" disabled selected>Pilih Tier Class</option>';

                if (data.airline_capacities.economy > 0) classSelect.innerHTML +=
                    '<option value="economy">Economy</option>';
                if (data.airline_capacities.business > 0) classSelect.innerHTML +=
                    '<option value="business">Business</option>';
                if (data.airline_capacities.first_class > 0) classSelect.innerHTML +=
                    '<option value="first_class">First Class</option>';
            });

        updateWizardUI();
    }

    function closeBookingModal() {
        document.getElementById('bookingModal').classList.add('hidden');
        document.getElementById('bookingModal').classList.remove('flex');
    }

    function changeStep(delta) {
        if (delta === 1 && !validateStep(currentStep)) return;

        currentStep += delta;
        updateWizardUI();
    }

    function validateStep(step) {
        if (step === 1) {
            const cls = document.getElementById('wizard_ticket_class').value;
            const count = parseInt(document.getElementById('wizard_passenger_count').value);
            if (!cls) {
                alert('Pilih kelas tiket!');
                return false;
            }
            if (count < 1 || count > 5) {
                alert('Jumlah penumpang min 1, max 5.');
                return false;
            }

            wizardData.class = cls;
            wizardData.passengers = count;

            // Trigger seat load if moving to step 2
            loadSeats();
            return true;
        }
        if (step === 2) {
            if (wizardData.seats.length !== wizardData.passengers) {
                alert(`Harap pilih ${wizardData.passengers} kursi.`);
                return false;
            }
            document.getElementById('wizard_selected_seats_input').value = JSON.stringify(wizardData.seats);
            renderPassengerInputs();
            return true;
        }
        if (step === 3) {
            // Check HTML5 validation manually or relying on form submission?
            // Better to check manually since form isn't submitting yet.
            const emailInput = document.querySelector('#bookingWizardForm input[name="passenger_email"]');
            const email = emailInput ? emailInput.value : '';
            if (!email || !email.includes('@')) {
                alert('Isi email dengan benar.');
                return false;
            }

            const names = document.querySelectorAll('#bookingWizardForm input[name^="passengers"]');
            let valid = true;
            names.forEach(input => {
                if (!input.value) valid = false;
            });
            if (!valid) {
                alert('Isi semua nama penumpang.');
                return false;
            }

            updateSummary();
            return true;
        }
        return true;
    }

    function updateWizardUI() {
        // Show/Hide Steps
        for (let i = 1; i <= totalSteps; i++) {
            const el = document.getElementById(`step${i}`);
            if (i === currentStep) el.classList.remove('hidden');
            else el.classList.add('hidden');
        }

        // Progress Bar
        const pct = (currentStep / totalSteps) * 100;
        document.getElementById('progressBar').style.width = `${pct}%`;

        // Buttons
        document.getElementById('prevBtn').disabled = currentStep === 1;

        const nextBtn = document.getElementById('nextBtn');
        const submitBtn = document.getElementById('submitWizardBtn');

        if (currentStep === totalSteps) {
            nextBtn.classList.add('hidden');
            submitBtn.classList.remove('hidden');
        } else {
            nextBtn.innerText = "Lanjut";
            nextBtn.classList.remove('hidden');
            submitBtn.classList.add('hidden');
        }
    }

    // --- SEAT LOGIC ---
    let allSeatsData = [];
    let capacitiesData = {};

    function loadSeats() {
        fetch(`/user/bookings/available-seats/${wizardData.flightId}`)
            .then(res => res.json())
            .then(data => {
                allSeatsData = data.seats;
                capacitiesData = data.capacities;
                seatPage = 1;
                renderWizardSeatMap();

                // Update instruction text
                document.getElementById('wizard_seat_instruction').innerText =
                    `Pilih ${wizardData.passengers} Kursi untuk kelas ${wizardData.class.toUpperCase()}`;

                // Capacity Info
                const available = allSeatsData.filter(s => s.class === wizardData.class && s.available).length;
                document.getElementById('wizard_capacity_info').innerText = `Tersedia: ${available}`;
            });
    }

    function renderWizardSeatMap() {
        const container = document.getElementById('wizard_seat_layout');
        container.innerHTML = '';

        const filtered = allSeatsData.filter(s => s.class === wizardData.class);

        if (filtered.length === 0) {
            container.innerHTML = '<p class="text-red-500">Tidak ada kursi.</p>';
            return;
        }

        const totalPages = Math.ceil(filtered.length / seatsPerPage);
        const start = (seatPage - 1) * seatsPerPage;
        const end = Math.min(start + seatsPerPage, filtered.length);
        const pageSeats = filtered.slice(start, end);

        // Pagination Controls
        const controls = document.createElement('div');
        controls.className = "flex justify-between w-full mb-4 px-4";
        controls.innerHTML = `
            <button type="button" class="px-3 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300 disabled:opacity-50" ${seatPage===1?'disabled':''} onclick="changeSeatPage(-1)">Prev</button>
            <span class="text-gray-600 font-medium">Halaman ${seatPage} / ${totalPages}</span>
            <button type="button" class="px-3 py-1 bg-gray-200 rounded text-sm hover:bg-gray-300 disabled:opacity-50" ${seatPage===totalPages?'disabled':''} onclick="changeSeatPage(1)">Next</button>
        `;
        // Re-bind to avoid global scope issues if onclick simple strings fail
        controls.querySelector('button:first-child').onclick = () => changeSeatPage(-1);
        controls.querySelector('button:last-child').onclick = () => changeSeatPage(1);

        const grid = document.createElement('div');
        grid.className = "grid grid-cols-6 gap-3";

        pageSeats.forEach(seat => {
            const btn = document.createElement('button');
            btn.type = 'button';
            btn.innerText = seat.code;
            const isSelected = wizardData.seats.includes(seat.code);

            let cls = "w-10 h-10 rounded text-sm font-bold border transition transform hover:scale-105 ";
            if (!seat.available) {
                cls += "bg-red-100 text-red-400 cursor-not-allowed border-red-200";
                btn.disabled = true;
            } else if (isSelected) {
                cls += "bg-indigo-600 text-white shadow-lg border-indigo-700 ring-2 ring-indigo-300";
            } else {
                // Color by class
                if (seat.class === 'first_class') cls +=
                    "bg-purple-100 text-purple-700 border-purple-200 hover:bg-purple-200";
                else if (seat.class === 'business') cls +=
                    "bg-blue-100 text-blue-700 border-blue-200 hover:bg-blue-200";
                else cls += "bg-green-100 text-green-700 border-green-200 hover:bg-green-200";
            }
            btn.className = cls;
            btn.onclick = () => toggleWizardSeat(seat.code);
            grid.appendChild(btn);
        });

        container.appendChild(controls);
        container.appendChild(grid);
    }

    function changeSeatPage(d) {
        const filtered = allSeatsData.filter(s => s.class === wizardData.class);
        const totalPages = Math.ceil(filtered.length / seatsPerPage);
        seatPage = Math.max(1, Math.min(seatPage + d, totalPages));
        renderWizardSeatMap();
    }

    function toggleWizardSeat(code) {
        if (wizardData.seats.includes(code)) {
            wizardData.seats = wizardData.seats.filter(s => s !== code);
        } else {
            if (wizardData.seats.length < wizardData.passengers) {
                wizardData.seats.push(code);
            } else {
                alert(`Maksimal ${wizardData.passengers} kursi.`);
            }
        }
        document.getElementById('wizard_selected_list').innerText = wizardData.seats.length > 0 ?
            `Kursi: ${wizardData.seats.join(', ')}` : '';
        renderWizardSeatMap();
    }

    // --- PASSENGER FORMS ---
    function renderPassengerInputs() {
        const container = document.getElementById('wizard_passenger_forms_container');
        if (!container) return; // safety

        // Only rebuild if count changed to preserve inputs?
        // For simplicity, let's keep it simple. If we want preservation, we need to read values first.
        // We'll just clear for now or simple check.
        container.innerHTML = '';

        for (let i = 0; i < wizardData.passengers; i++) {
            const div = document.createElement('div');
            div.className = "border p-4 rounded bg-gray-50 mb-3";
            div.innerHTML = `
                <h5 class="text-xs font-bold text-gray-400 uppercase mb-2">Penumpang ${i+1} (Kursi ${wizardData.seats[i] || '-'})</h5>
                <div class="grid grid-cols-4 gap-2">
                    <div class="col-span-1">
                        <select name="passengers[${i}][title]" class="w-full rounded text-sm border-gray-300">
                            <option value="Tuan">Tuan</option>
                            <option value="Nyonya">Nyonya</option>
                        </select>
                    </div>
                    <div class="col-span-3">
                        <input type="text" name="passengers[${i}][name]" class="w-full rounded text-sm border-gray-300" placeholder="Nama Lengkap" required>
                    </div>
                     <input type="hidden" name="selected_seats[]" value="${wizardData.seats[i]}">
                </div>
            `;
            container.appendChild(div);
        }
    }

    // --- SUMMARY ---
    function updateSummary() {
        const container = document.getElementById('wizard_summary_content');

        // Fix selector to be specific to this form
        const email = document.querySelector('#bookingWizardForm input[name="passenger_email"]').value;

        const passengers = [];
        // Better iteration
        const pContainer = document.getElementById('wizard_passenger_forms_container');
        Array.from(pContainer.children).forEach((div, idx) => {
            const title = div.querySelector('select').value;
            const name = div.querySelector('input[type="text"]').value;
            const seat = wizardData.seats[idx];
            passengers.push({
                title,
                name,
                seat
            });
        });

        // Calculate Price
        let price = 0;
        if (wizardData.class === 'economy') price = wizardData.flightData.price_economy;
        if (wizardData.class === 'business') price = wizardData.flightData.price_business;
        if (wizardData.class === 'first_class') price = wizardData.flightData.price_first_class;

        const total = price * wizardData.passengers;

        container.innerHTML = `
            <div class="flex justify-between mb-4 border-b pb-2">
                <span class="font-bold text-gray-700">Total Harga</span>
                <span class="font-bold text-xl text-green-600">Rp ${new Intl.NumberFormat('id-ID').format(total)}</span>
            </div>
            
            <div class="bg-indigo-50 p-4 rounded-lg mb-4 border border-indigo-100">
                <h4 class="font-bold text-indigo-700 mb-2">${wizardData.flightData.airline} (${wizardData.flightData.flight_code})</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                    <div>
                        <p class="text-gray-500 font-medium">Berangkat</p>
                        <p class="font-bold text-gray-900">${wizardData.flightData.from_airport.city} (${wizardData.flightData.from_airport.code})</p>
                        <p class="text-gray-600">${wizardData.flightData.departure_date} - ${wizardData.flightData.departure_time}</p>
                    </div>
                    <div class="flex items-center justify-center">
                        <svg class="w-6 h-6 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </div>
                    <div>
                        <p class="text-gray-500 font-medium">Tiba</p>
                        <p class="font-bold text-gray-900">${wizardData.flightData.to_airport.city} (${wizardData.flightData.to_airport.code})</p>
                        <p class="text-gray-600">${wizardData.flightData.arrival_date} - ${wizardData.flightData.arrival_time}</p>
                    </div>
                </div>
                 <div class="mt-2 text-xs text-indigo-600 font-semibold border-t border-indigo-200 pt-2">
                    Kelas: ${wizardData.class.replace('_', ' ').toUpperCase()} | Kontak: ${email}
                </div>
            </div>

            <h5 class="font-bold text-gray-700 mb-2 text-sm">Daftar Penumpang:</h5>
            <div class="space-y-2">
                ${passengers.map((p, i) => `
                    <div class="flex justify-between text-sm bg-white p-2 rounded border">
                        <span>${i+1}. ${p.title} ${p.name}</span>
                        <span class="font-mono font-bold bg-indigo-100 text-indigo-700 px-2 rounded">${p.seat}</span>
                    </div>
                `).join('')}
            </div>
         `;
    }
</script>
