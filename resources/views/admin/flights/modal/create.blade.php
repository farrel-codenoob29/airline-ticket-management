<div id="createFlightModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div id="modalContent"
        class="modal-content bg-white p-6 rounded shadow max-w-md w-full transform transition-all duration-300 opacity-0 -translate-y-20">
        <h2 class="text-xl font-semibold mb-4">Tambah Penerbangan</h2>

        <form id="createFlightForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium">Kode Penerbangan</label>
                <input type="text" name="flight_code" placeholder="AB001" class="w-full px-3 py-2 border rounded" maxlength="5" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Maskapai</label>
                <input type="text" name="airline" class="w-full px-3 py-2 border rounded" required>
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
            <div class="mb-3">
                <label class="block text-sm font-medium">Kapasitas</label>
                <input type="number" name="capacity" min="1" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="flex justify-end space-x-2">
                <button type="button" id="closeCreateModal"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</button>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah</button>
            </div>
        </form>

    </div>
</div>
