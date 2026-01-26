<div id="createAirlineModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50 hidden">
    <div id="modalContent"
        class="modal-content bg-white p-6 rounded shadow max-w-md w-full transform transition-all duration-300 opacity-0 -translate-y-20">
        <h2 class="text-xl font-semibold mb-4">Tambah Maskapai</h2>

        <form id="createAirlineForm">
            @csrf
            <div class="mb-3">
                <label class="block text-sm font-medium">Kode Maskapai (e.g. GA)</label>
                <input type="text" name="code" placeholder="GA" class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Nama Maskapai</label>
                <input type="text" name="name" placeholder="Garuda Indonesia"
                    class="w-full px-3 py-2 border rounded" required>
            </div>
            <div class="mb-3">
                <label class="block text-sm font-medium">Negara Asal</label>
                <input type="text" name="country" placeholder="Indonesia" class="w-full px-3 py-2 border rounded"
                    required>
            </div>

            <h3 class="font-semibold mb-2 mt-4 text-gray-700">Kapasitas Kursi</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                <div class="mb-3">
                    <label class="block text-sm font-medium">Ekonomi</label>
                    <input type="number" name="capacity_economy" min="0"
                        class="w-full px-3 py-2 border rounded">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">Bisnis</label>
                    <input type="number" name="capacity_business" min="0"
                        class="w-full px-3 py-2 border rounded">
                </div>
                <div class="mb-3">
                    <label class="block text-sm font-medium">First Class</label>
                    <input type="number" name="capacity_first_class" min="0"
                        class="w-full px-3 py-2 border rounded">
                </div>
            </div>

            <div class="flex justify-end space-x-2">
                <button type="button" id="closeCreateAirlineModal"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">Batal</button>
                <button type="submit"
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Tambah</button>
            </div>
        </form>

    </div>
</div>
