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
                <label for="ticket_class" class="block text-sm font-medium">Kelas Tiket</label>
                <select name="ticket_class" id="ticket_class" class="w-full border rounded p-2" required>
                    <option value="economy">Economy</option>
                    <option value="business">Business</option>
                    <option value="first_class">First Class</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="block mb-2 text-sm font-medium text-gray-700">Pilih Kursi</label>
                <input type="hidden" name="seat_number" id="seat_number_input">

                <div id="seat-layout" class="grid grid-cols-6 gap-2">
                    <!-- Kursi akan dirender via JavaScript -->
                </div>
                <!-- Info Kapasitas -->
                <p id="seat-capacity-info" class="text-xs text-center text-gray-500 mt-2 font-medium"></p>

                <!-- Tombol Pagination -->
                <div class="flex items-center justify-between mt-4">
                    <button id="prevPageBtn" type="button" class="text-sm text-blue-600 hover:underline"
                        onclick="changeSeatPage(-1)">Previous</button>
                    <span id="seatPageIndicator" class="text-sm text-gray-700">Halaman 1</span>
                    <button id="nextPageBtn" type="button" class="text-sm text-blue-600 hover:underline"
                        onclick="changeSeatPage(1)">Next</button>
                </div>

                <p id="selected-seat-text" class="mt-2 text-sm text-gray-600"></p>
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
