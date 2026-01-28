<x-app-layout>
    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white p-8 rounded-xl shadow-lg text-center">
                <div class="mb-6">
                    <div
                        class="w-20 h-20 bg-green-100 rounded-full flex items-center justify-center mx-auto text-green-600">
                        <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                </div>

                <h2 class="text-3xl font-bold text-gray-800 mb-4">Pembayaran Berhasil!</h2>
                <p class="text-gray-600 mb-8">Terima kasih telah melakukan pembayaran. E-Ticket Anda sedang diproses dan
                    akan segera diterbitkan.</p>

                <div class="bg-gray-50 rounded-lg p-6 mb-8 text-left">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <p class="text-sm text-gray-500">Kode Booking</p>
                            <p class="font-bold text-gray-800">{{ $booking->booking_code }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">Status</p>
                            <span
                                class="inline-block px-2 py-1 bg-green-100 text-green-700 text-xs font-bold rounded">CONFIRMED</span>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col space-y-3 sm:flex-row sm:space-y-0 sm:space-x-4 justify-center">
                    <a href="{{ route('user.bookings.index') }}"
                        class="px-6 py-3 bg-gray-100 text-gray-700 font-bold rounded-lg hover:bg-gray-200 transition">
                        Cek Booking Saya
                    </a>
                    <a href="{{ route('user.bookings.ticket', $booking->id) }}" target="_blank"
                        class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow-lg transition">
                        Download E-Ticket
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
