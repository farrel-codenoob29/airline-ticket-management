<!-- EDIT FLIGHT MODAL -->
<div id="editFlightModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50">
    <div id="modalContent"
        class="modal-content mx-auto mt-20 w-full max-w-md transform rounded-lg bg-white p-6 transition-all duration-300 opacity-0 -translate-y-20">
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-4">Edit Penerbangan</h2>
            <form id="editFlightForm">
                <input type="hidden" name="id" id="editFlightId">

                <div class="mb-4">
                    <label for="edit_flight_code" class="block text-sm font-medium text-gray-700">Kode
                        Penerbangan</label>
                    <input type="text" name="flight_code" id="edit_flight_code"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label for="edit_airline" class="block text-sm font-medium text-gray-700">Maskapai</label>
                    <input type="text" name="airline" id="edit_airline"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Bandara Asal</label>
                    <select name="from_airport_id" id="edit_from_airport_id" class="w-full px-3 py-2 border rounded"
                        required>
                        <option selected hidden>-- Pilih Bandara Asal --</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">{{ $airport->code }} - {{ $airport->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Bandara Tujuan</label>
                    <select name="to_airport_id" id="edit_to_airport_id" class="w-full px-3 py-2 border rounded"
                        required>
                        <option selected hidden>-- Pilih Bandara Tujuan --</option>
                        @foreach ($airports as $airport)
                            <option value="{{ $airport->id }}">{{ $airport->code }} - {{ $airport->city }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label for="edit_departure_time" class="block text-sm font-medium text-gray-700">Waktu
                        Keberangkatan</label>
                    <input type="datetime-local" name="departure_time" id="edit_departure_time"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label for="edit_arrival_time" class="block text-sm font-medium text-gray-700">Waktu
                        Kedatangan</label>
                    <input type="datetime-local" name="arrival_time" id="edit_arrival_time"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label for="edit_capacity" class="block text-sm font-medium text-gray-700">Kapasitas</label>
                    <input type="number" name="capacity" id="edit_capacity"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required
                        min="1">
                </div>

                <h3 class="font-semibold mb-2 mt-4 text-gray-700">Harga Tiket</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Ekonomi</label>
                        <input type="number" name="price_economy" id="edit_price_economy" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Bisnis</label>
                        <input type="number" name="price_business" id="edit_price_business" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">First Class</label>
                        <input type="number" name="price_first_class" id="edit_price_first_class" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" id="closeEditModalButton"
                        class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
