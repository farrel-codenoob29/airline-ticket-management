<!-- EDIT MODAL -->
<div id="editAirportModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50">
    <div id='modalContent'
        class="modal-content mx-auto mt-20 w-full max-w-md transform rounded-lg bg-white p-6 transition-all duration-300 opacity-0 -translate-y-20">
        <!-- Form Edit -->
        <div class="p-6">
            <h2 class="text-xl font-semibold mb-4">Edit Bandara</h2>
            <form id="editAirportForm">
                <div class="mb-4">
                    <input type="hidden" id="editAirportId" name="id">
                    <label for="code" class="block text-sm font-medium text-gray-700">Kode</label>
                    <input type="text" name="code" id="edit_code"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>
                <div class="mb-4">
                    <label for="name" class="block text-sm font-medium text-gray-700">Nama Bandara</label>
                    <input type="text" name="name" id="edit_name"
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm p-2" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium">Negara</label>
                    <select name="country" id="editCountrySelect" class="w-full border p-2 rounded" required>
                        <option selected hidden>Pilih Negara</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium">Kota</label>
                    <select name="city" id="editCitySelect" class="w-full border p-2 rounded" required>
                        <option value="">Pilih Kota (pilih negaranya dulu)</option>
                    </select>
                </div>
                <div class="flex justify-end space-x-2">
                    <button id="closeEditModalButton" type="button"
                        class="px-4 py-2 bg-gray-200 rounded-md hover:bg-gray-300"
                        onclick="closeEditModal()">Cancel</button>
                    <button type="submit"
                        class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
