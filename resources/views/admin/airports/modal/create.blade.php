<!-- Modal Create Airport -->
<div id="createAirportModal"
    class="fixed inset-0 flex items-center justify-center z-50 hidden overflow-y-auto bg-black/50">
    <div id="modalContent"
        class="modal-content bg-white p-6 rounded shadow max-w-md w-full transform transition-all duration-300 opacity-0 -translate-y-20">
        <h2 class="text-xl font-semibold mb-4">Tambah Bandara</h2>

        <form id="createAirportForm">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium">Kode</label>
                <input type="text" name="code" placeholder="ABC" class="w-full border p-2 rounded" maxlength="3"
                    required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Nama</label>
                <input type="text" name="name" class="w-full border p-2 rounded" required>
            </div>
            <div class="mb-4">
                <label class="block text-sm font-medium">Negara</label>
                <select name="country" id="countrySelect" class="w-full border p-2 rounded" required>
                    <option selected hidden>Pilih Negara</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block text-sm font-medium">Kota</label>
                <select name="city" id="citySelect" class="w-full border p-2 rounded" required>
                    <option value="">Pilih Kota (pilih negaranya dulu)</option>
                </select>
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
