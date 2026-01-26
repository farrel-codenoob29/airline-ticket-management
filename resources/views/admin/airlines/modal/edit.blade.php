<div id="editAirlineModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50">
    <div id="modalContent"
        class="modal-content mx-auto mt-20 w-full max-w-md transform rounded-lg bg-white p-6 transition-all duration-300 opacity-0 -translate-y-20">
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-4">Edit Maskapai</h2>
            <form id="editAirlineForm">
                <input type="hidden" name="id" id="editAirlineId">

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Kode Maskapai</label>
                    <input type="text" name="code" id="edit_airline_code"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Nama Maskapai</label>
                    <input type="text" name="name" id="edit_airline_name"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700">Negara Asal</label>
                    <input type="text" name="country" id="edit_airline_country"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>

                <h3 class="font-semibold mb-2 mt-4 text-gray-700">Kapasitas Kursi</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-3">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Ekonomi</label>
                        <input type="number" name="capacity_economy" id="edit_capacity_economy" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">Bisnis</label>
                        <input type="number" name="capacity_business" id="edit_capacity_business" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700">First Class</label>
                        <input type="number" name="capacity_first_class" id="edit_capacity_first_class" min="0"
                            class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2">
                    </div>
                </div>

                <div class="flex justify-end space-x-2">
                    <button type="button" id="closeEditAirlineModal"
                        class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300">Batal</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
