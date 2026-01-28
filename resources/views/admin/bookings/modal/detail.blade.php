<div id="bookingDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog"
    aria-modal="true">
    <!-- Backdrop -->
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity opacity-0" id="detailBackdrop">
    </div>

    <div class="flex min-h-full items-center justify-center p-4 text-center sm:p-0">
        <div id="detailContent"
            class="modal-content relative transform overflow-hidden rounded-2xl bg-white text-left shadow-2xl transition-all sm:my-8 sm:w-full sm:max-w-2xl opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95">

            <!-- Modal Header -->
            <div class="bg-white px-4 pb-4 pt-5 sm:p-6 sm:pb-4 border-b border-gray-100">
                <div class="sm:flex sm:items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full bg-blue-100">
                            <svg class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                    d="M16.5 6v.75m0 3v.75m0 3v.75m0 3V18m-9-5.25h5.25M7.5 15h3M3.375 5.25c-.621 0-1.125.504-1.125 1.125v3.026a2.999 2.999 0 010 5.198v3.026c0 .621.504 1.125 1.125 1.125h17.25c.621 0 1.125-.504 1.125-1.125v-3.026a2.999 2.999 0 010-5.198V6.375c0-.621-.504-1.125-1.125-1.125H3.375z" />
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-semibold leading-6 text-gray-900" id="modal-title">Detail Booking
                            </h3>
                            <p class="text-sm text-gray-500">Informasi lengkap penerbangan dan penumpang.</p>
                        </div>
                    </div>
                    <button type="button" id="closeDetailModalBtn"
                        class="text-gray-400 hover:text-gray-500 transition-colors">
                        <span class="sr-only">Close</span>
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="bg-white px-6 py-6">
                <!-- Status Bar -->
                <div class="mb-6 flex items-center justify-between p-4 bg-gray-50 rounded-xl border border-gray-100">
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Status Invoice</span>
                        <div class="mt-1" id="detail_status">
                            <!-- Status badge will be injected here -->
                        </div>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Total
                            Pembayaran</span>
                        <div class="mt-1 text-lg font-bold text-gray-900" id="detail_total_price">
                            <!-- Price injected here in JS maybe? I need to ensure JS updates this -->
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- Column 1: Passenger Info -->
                    <div class="space-y-4">
                        <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wide border-b pb-2">Informasi
                            Penumpang</h4>

                        <div class="flex items-start gap-3">
                            <div
                                class="mt-1 h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Nama Lengkap</p>
                                <p class="font-medium text-gray-900" id="detail_passenger_name">-</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div
                                class="mt-1 h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Kelas Tiket</p>
                                <p class="font-medium text-gray-900" id="detail_class">-</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <div
                                class="mt-1 h-8 w-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                    </path>
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500">Nomor Kursi</p>
                                <p class="font-bold text-gray-900" id="detail_seat_number">-</p>
                                <span class="text-[10px] text-gray-400">Pilihan kursi penumpang</span>
                            </div>
                        </div>
                    </div>

                    <!-- Column 2: Flight Info + Payment Info -->
                    <div class="space-y-6">
                        <div class="space-y-4">
                            <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wide border-b pb-2">Detail
                                Penerbangan</h4>

                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-1 h-8 w-8 rounded-lg bg-sky-50 flex items-center justify-center text-sky-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Maskapai & Kode</p>
                                    <p class="font-medium text-gray-900"><span id="detail_airline">-</span> <span
                                            class="text-gray-400">|</span> <span id="detail_flight_code">-</span></p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-1 h-8 w-8 rounded-lg bg-sky-50 flex items-center justify-center text-sky-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                                        </path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Rute Penerbangan</p>
                                    <p class="font-medium text-gray-900" id="detail_route">-</p>
                                </div>
                            </div>

                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-1 h-8 w-8 rounded-lg bg-sky-50 flex items-center justify-center text-sky-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Waktu Berangkat</p>
                                    <p class="font-medium text-gray-900" id="detail_departure">-</p>
                                </div>
                            </div>
                        </div>

                        <!-- Payment Info -->
                        <div class="space-y-4">
                            <h4 class="text-sm font-bold text-gray-900 uppercase tracking-wide border-b pb-2">Informasi
                                Pembayaran</h4>
                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-1 h-8 w-8 rounded-lg bg-green-50 flex items-center justify-center text-green-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Metode Pembayaran</p>
                                    <p class="font-medium text-gray-900" id="detail_payment_method">-</p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div
                                    class="mt-1 h-8 w-8 rounded-lg bg-green-50 flex items-center justify-center text-green-600">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                        </path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-500">Waktu Pembayaran</p>
                                    <p class="font-medium text-gray-900" id="detail_paid_at">-</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button type="button" id="closeDetailModal"
                    class="px-5 py-2.5 bg-white text-gray-700 border border-gray-300 rounded-xl hover:bg-gray-100 font-medium transition-colors shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-200">
                    Tutup Detail
                </button>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('detailBackdrop').addEventListener('click', function() {
            document.getElementById('closeDetailModalBtn').click();
        });
        document.getElementById('closeDetailModalBtn').addEventListener('click', function() {
            document.getElementById('closeDetailModal').click();
        });
    </script>
</div>
