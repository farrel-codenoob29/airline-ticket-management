<!-- EDIT FLIGHT MODAL -->
<div id="editFlightModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="editModalBackdrop"></div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div id="editModalContent"
            class="modal-content relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <!-- Modal Header -->
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="sm:flex sm:items-center">
                    <div
                        class="mx-auto flex h-12 w-12 flex-shrink-0 items-center justify-center rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                        <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M16.862 4.487l1.687-1.688a1.875 1.875 0 112.652 2.652L10.582 16.07a4.5 4.5 0 01-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 011.13-1.897l8.932-8.931zm0 0L19.5 7.125M18 14v4.75A2.25 2.25 0 0115.75 21H5.25A2.25 2.25 0 013 18.75V8.25A2.25 2.25 0 015.25 6H10" />
                        </svg>

                    </div>
                    <div class="mt-3 text-center sm:ml-4 sm:mt-0 sm:text-left">
                        <h3 class="text-xl font-semibold leading-6 text-gray-900" id="modal-title">Edit Penerbangan</h3>
                        <div class="mt-1">
                            <p class="text-sm text-gray-500">Perbarui informasi penerbangan.</p>
                        </div>
                    </div>
                    <button type="button" id="closeEditModalHeader"
                        class="absolute top-4 right-4 text-gray-400 hover:text-gray-500">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <form id="editFlightForm" class="px-4 py-4 sm:p-6">
                <input type="hidden" name="id" id="editFlightId">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Kode Penerbangan -->
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Kode Penerbangan</label>
                        <input type="text" name="flight_code" id="edit_flight_code"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            required>
                    </div>

                    <!-- Maskapai -->
                    <div class="md:col-span-1">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Maskapai</label>
                        <select name="airline_id" id="edit_airline_id"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            required>
                            <option selected hidden>-- Pilih Maskapai --</option>
                            @foreach ($airlines as $airline)
                                <option value="{{ $airline->id }}" data-economy="{{ $airline->capacity_economy }}"
                                    data-business="{{ $airline->capacity_business }}"
                                    data-first="{{ $airline->capacity_first_class }}"
                                    data-total="{{ $airline->total_capacity }}">
                                    {{ $airline->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Info Kapasitas -->
                <div id="edit_capacity_info" class="mb-4 hidden bg-blue-50 border border-blue-100 rounded-xl p-3 mt-4">
                    <p class="text-xs font-semibold text-blue-700 uppercase tracking-wider mb-2">Detail Kapasitas</p>
                    <div class="grid grid-cols-4 gap-2 text-center text-sm">
                        <div class="bg-white p-2 rounded-lg shadow-sm">
                            <span class="block text-gray-500 text-xs">Total</span>
                            <span class="font-bold text-gray-800" id="edit_info_total">0</span>
                        </div>
                        <div class="bg-white p-2 rounded-lg shadow-sm">
                            <span class="block text-gray-500 text-xs">Eko</span>
                            <span class="font-bold text-gray-800" id="edit_info_economy">0</span>
                        </div>
                        <div class="bg-white p-2 rounded-lg shadow-sm">
                            <span class="block text-gray-500 text-xs">Bisnis</span>
                            <span class="font-bold text-gray-800" id="edit_info_business">0</span>
                        </div>
                        <div class="bg-white p-2 rounded-lg shadow-sm">
                            <span class="block text-gray-500 text-xs">First</span>
                            <span class="font-bold text-gray-800" id="edit_info_first">0</span>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <!-- Bandara Asal -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bandara Asal</label>
                        <select name="from_airport_id" id="edit_from_airport_id"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            required>
                            <option selected hidden>-- Pilih Bandara Asal --</option>
                            @foreach ($airports as $airport)
                                <option value="{{ $airport->id }}">{{ $airport->code }} - {{ $airport->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <!-- Bandara Tujuan -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bandara Tujuan</label>
                        <select name="to_airport_id" id="edit_to_airport_id"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            required>
                            <option selected hidden>-- Pilih Bandara Tujuan --</option>
                            @foreach ($airports as $airport)
                                <option value="{{ $airport->id }}">{{ $airport->code }} - {{ $airport->city }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <!-- Waktu Berangkat -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Keberangkatan</label>
                        <input type="datetime-local" name="departure_time" id="edit_departure_time"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            required>
                    </div>
                    <!-- Waktu Tiba -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Waktu Kedatangan</label>
                        <input type="datetime-local" name="arrival_time" id="edit_arrival_time"
                            class="w-full rounded-xl border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors"
                            required>
                    </div>
                </div>

                <h3 class="font-semibold text-gray-900 mt-6 mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-600" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Harga Tiket
                </h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Ekonomi</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="price_economy" id="edit_price_economy" min="0"
                                placeholder="0"
                                class="block w-full rounded-xl border-gray-300 pl-9 focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">Bisnis</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="price_business" id="edit_price_business" min="0"
                                placeholder="0"
                                class="block w-full rounded-xl border-gray-300 pl-9 focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-gray-500 mb-1">First Class</label>
                        <div class="relative rounded-md shadow-sm">
                            <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                                <span class="text-gray-500 sm:text-sm">Rp</span>
                            </div>
                            <input type="number" name="price_first_class" id="edit_price_first_class"
                                min="0" placeholder="0"
                                class="block w-full rounded-xl border-gray-300 pl-9 focus:border-blue-500 focus:ring-blue-500 sm:text-sm">
                        </div>
                    </div>
                </div>

                <div class="mt-8 flex justify-end space-x-3">
                    <button type="button" id="closeEditModalButton"
                        class="px-4 py-2 bg-white text-gray-700 border border-gray-300 rounded-xl hover:bg-gray-50 font-medium transition-colors shadow-sm">Batal</button>
                    <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-medium shadow-lg shadow-blue-600/30 transition-all hover:-translate-y-0.5">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('edit_airline_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const infoTotal = selected.getAttribute('data-total');
            const infoEconomy = selected.getAttribute('data-economy') || '-';
            const infoBusiness = selected.getAttribute('data-business') || '-';
            const infoFirst = selected.getAttribute('data-first') || '-';

            document.getElementById('edit_info_total').textContent = infoTotal;
            document.getElementById('edit_info_economy').textContent = infoEconomy;
            document.getElementById('edit_info_business').textContent = infoBusiness;
            document.getElementById('edit_info_first').textContent = infoFirst;

            document.getElementById('edit_capacity_info').classList.remove('hidden');
        });

        // Close modal on backdrop click
        document.getElementById('editModalBackdrop').addEventListener('click', function() {
            document.getElementById('closeEditModalButton').click();
        });

        // Add close logic for the header X button
        document.getElementById('closeEditModalHeader').addEventListener('click', function() {
            document.getElementById('closeEditModalButton').click();
        });
    </script>
</div>
