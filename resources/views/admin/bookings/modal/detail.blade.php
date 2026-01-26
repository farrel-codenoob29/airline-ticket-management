<div id="bookingDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-black/50">
    <div id="modalContent"
        class="modal-content mx-auto mt-20 w-full max-w-md transform rounded-lg bg-white p-6 transition-all duration-300 opacity-0 -translate-y-20">
        <div class="p-4">
            <h2 class="text-xl font-semibold mb-4">Detail Booking</h2>

            <div class="space-y-3">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nama Penumpang</label>
                    <p id="detail_passenger_name" class="text-gray-900 font-semibold">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Maskapai</label>
                    <p id="detail_airline" class="text-gray-900">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kode Penerbangan</label>
                    <p id="detail_flight_code" class="text-gray-900">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Kelas</label>
                    <p id="detail_class" class="text-gray-900">-</p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Nomor Kursi</label>
                    <p id="detail_seat_number" class="text-gray-900 font-bold bg-gray-100 inline-block px-2 rounded">-
                    </p>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700">Status</label>
                    <p id="detail_status" class="text-gray-900">-</p>
                </div>
            </div>

            <div class="flex justify-end mt-6">
                <button type="button" id="closeDetailModal"
                    class="px-4 py-2 bg-gray-500 text-white rounded hover:bg-gray-600">Tutup</button>
            </div>
        </div>
    </div>
</div>
