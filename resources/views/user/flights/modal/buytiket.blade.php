<!-- Modal -->
<div id="bookingModal" class="fixed inset-0 bg-black bg-opacity-40 hidden justify-center items-center z-50">
    <div class="bg-white p-6 rounded-lg w-full max-w-md">
        <h2 class="text-xl font-semibold mb-4">Pesan Tiket</h2>
        <form method="POST" action="{{ route('user.bookings.store') }}">
            @csrf
            <input type="hidden" name="flight_id" id="flight_id_modal">

            <div class="mb-4">
                <label for="passenger_name" class="block text-sm font-medium">Nama Penumpang</label>
                <input type="text" name="passenger_name" required class="w-full border rounded p-2">
            </div>

            <div class="mb-4">
                <label for="seat_number" class="block mb-2 text-sm font-medium text-gray-700">Pilih Kursi</label>
                <select name="seat_number" id="seat_number" class="w-full border-gray-300 rounded-lg shadow-sm">
                    <option selected hidden>Pilih Kursi</option>
                </select>
            </div>

            <div class="flex justify-between mt-6">
                <button type="button" onclick="closeModal()"
                    class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Batal
                </button>

                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                    Konfirmasi Booking
                </button>
            </div>
        </form>
    </div>
</div>
