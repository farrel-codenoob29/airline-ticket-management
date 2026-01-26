<div id="createFlightModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div id="modalContent"
        class="modal-content bg-white p-6 rounded shadow max-w-md w-full transform transition-all duration-300 opacity-0 -translate-y-20">
        <h2 class="text-xl font-semibold mb-4">Tambah Penerbangan</h2>

        <form id="createFlightForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium">Kode Penerbangan</label>
                <input type="text" name="flight_code" placeholder="AB001" class="w-full px-3 py-2 border rounded"
                    maxlength="5" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Maskapai</label>
                <select name="airline_id" id="create_airline_id" class="w-full px-3 py-2 border rounded" required>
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

            <div id="capacity_info" class="mb-3 hidden bg-gray-100 p-2 rounded">
                <p class="text-sm font-medium text-gray-700">Detail Kapasitas:</p>
                <ul class="text-sm text-gray-600 list-disc list-inside">
                    <li>Total: <span id="info_total">0</span></li>
                    <li>Ekonomi: <span id="info_economy">0</span></li>
                    <li>Bisnis: <span id="info_business">0</span></li>
                    <li>First Class: <span id="info_first">0</span></li>
                </ul>
            </div>

            <div class="mb-3">
                <label class="block text-sm font-medium">Bandara Asal</label>
                <select name="from_airport_id" class="w-full px-3 py-2 border rounded" required>
                    <option selected hidden>-- Pilih Bandara Asal --</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}">{{ $airport->code }} - {{ $airport->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Bandara Tujuan</label>
                <select name="to_airport_id" class="w-full px-3 py-2 border rounded" required>
                    <option selected hidden>-- Pilih Bandara Tujuan --</option>
                    @foreach ($airports as $airport)
                        <option value="{{ $airport->id }}">{{ $airport->code }} - {{ $airport->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Waktu Keberangkatan</label>
                <input type="datetime-local" name="departure_time" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Waktu Kedatangan</label>
                <input type="datetime-local" name="arrival_time" class="w-full px-3 py-2 border rounded" required>
            </div>
            <!-- Capacity is now determined by airline -->

            <h3 class="font-semibold mb-2 mt-4 text-gray-700">Harga Tiket</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="mb-3">
                    <label class="block text-sm font-medium">Ekonomi</label>
                    <input type="number" name="price_economy" min="0" placeholder="Rp"
                        class="w-full px-3 py-2 border rounded">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">Bisnis</label>
                    <input type="number" name="price_business" min="0" placeholder="Rp"
                        class="w-full px-3 py-2 border rounded">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">First Class</label>
                    <input type="number" name="price_first_class" min="0" placeholder="Rp"
                        class="w-full px-3 py-2 border rounded">
                </div>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" id="closeCreateModal"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</button>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah</button>
            </div>
        </form>

    </div>

    <script>
        document.getElementById('create_airline_id').addEventListener('change', function() {
            const selected = this.options[this.selectedIndex];
            const infoTotal = selected.getAttribute('data-total');
            const infoEconomy = selected.getAttribute('data-economy') || '-';
            const infoBusiness = selected.getAttribute('data-business') || '-';
            const infoFirst = selected.getAttribute('data-first') || '-';

            document.getElementById('info_total').textContent = infoTotal;
            document.getElementById('info_economy').textContent = infoEconomy;
            document.getElementById('info_business').textContent = infoBusiness;
            document.getElementById('info_first').textContent = infoFirst;

            document.getElementById('capacity_info').classList.remove('hidden');
        });
    </script>
</div>
