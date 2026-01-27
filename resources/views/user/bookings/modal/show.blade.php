<div id="modal-{{ $booking->id }}"
    class="fixed inset-0 bg-black bg-opacity-60 flex items-center justify-center z-50 hidden backdrop-blur-sm"
    onclick="if(event.target === this) document.getElementById('modal-{{ $booking->id }}').classList.add('hidden')">
    <div class="bg-white w-full max-w-2xl mx-auto rounded-2xl shadow-2xl overflow-hidden relative animate-fade-in-up">

        <!-- Header -->
        <div class="bg-indigo-600 px-6 py-4 flex justify-between items-center text-white">
            <h2 class="text-lg font-bold">Detail Tiket #{{ $booking->booking_code }}</h2>
            <button onclick="document.getElementById('modal-{{ $booking->id }}').classList.add('hidden')"
                class="text-white hover:text-gray-200 text-2xl font-bold leading-none">
                &times;
            </button>
        </div>

        <div class="p-6 max-h-[80vh] overflow-y-auto">

            <!-- Status Banner -->
            <div class="mb-6 text-center">
                @if ($booking->status == 'confirmed')
                    <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg border border-green-200">
                        <span class="font-bold text-lg">Confirmed</span>
                        <p class="text-sm">Tiket Anda Siap Digunakan</p>
                    </div>
                @elseif($booking->status == 'cancelled')
                    <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg border border-red-200 text-left">
                        <span class="font-bold text-lg block mb-1">Dibatalkan</span>
                        <p class="text-sm mb-2">Tiket ini telah dibatalkan.</p>

                        @if ($booking->cancellation_reason)
                            <div class="bg-white bg-opacity-50 p-2 rounded mb-2">
                                <span
                                    class="text-xs font-semibold block uppercase tracking-wider opacity-75">Alasan:</span>
                                <p class="text-sm">{{ $booking->cancellation_reason }}</p>
                            </div>
                        @endif

                        @if ($booking->is_refunded)
                            <div
                                class="flex items-center text-green-700 font-bold bg-green-100 p-2 rounded border border-green-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M5 13l4 4L19 7"></path>
                                </svg>
                                Dana Telah DI-REFUND
                            </div>
                        @else
                            <!-- Jika perlu menampilkan status belum refund, atau hide saja -->
                        @endif
                    </div>
                @elseif($booking->payment_status == 'waiting_payment')
                    <div class="bg-red-50 text-red-700 px-4 py-3 rounded-lg border border-red-200">
                        <span class="font-bold text-lg block">Menunggu Pembayaran</span>
                        <p class="text-sm mb-3">Segera selesaikan pembayaran Anda</p>
                        <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                            class="inline-block bg-red-600 text-white px-6 py-2 rounded-full font-bold hover:bg-red-700 transition shadow-md">
                            Bayar Sekarang
                        </a>
                    </div>
                @elseif($booking->payment_status == 'pending_verification')
                    <div class="bg-blue-50 text-blue-700 px-4 py-3 rounded-lg border border-blue-200">
                        <div class="flex items-center justify-center space-x-2 mb-1">
                            <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor"
                                    stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                                </path>
                            </svg>
                            <span class="font-bold text-lg">Verifikasi Sedang Diproses</span>
                        </div>
                        <p class="text-sm">Admin sedang mengecek bukti pembayaran Anda.</p>
                    </div>
                @endif
            </div>

            <!-- Flight Details -->
            <div class="bg-gray-50 rounded-xl p-5 mb-6 border border-gray-100">
                <div class="flex items-center justify-between mb-4 border-b pb-4">
                    <div class="flex items-center space-x-3">
                        <!-- Fallback icon/logo if airline logo missing -->
                        <div
                            class="w-10 h-10 bg-indigo-100 rounded-full flex items-center justify-center text-indigo-600 font-bold text-xs">
                            {{ substr($booking->flight->airline->name, 0, 3) }}
                        </div>
                        <div>
                            <h4 class="font-bold text-gray-800">{{ $booking->flight->airline->name }}</h4>
                            <p class="text-xs text-gray-500">{{ $booking->flight->flight_code }} •
                                {{ ucfirst(str_replace('_', ' ', $booking->ticket_class)) }}</p>
                        </div>
                    </div>
                </div>

                <div class="flex items-center justify-between text-center relative">
                    <!-- Line connector -->
                    <div class="absolute top-1/2 left-10 right-10 border-t-2 border-dashed border-gray-300 -z-0"></div>

                    <div class="relative z-10 bg-gray-50 px-2">
                        <div class="text-2xl font-bold text-gray-800">
                            {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i') }}</div>
                        <div class="text-sm font-semibold text-gray-600">{{ $booking->flight->fromAirport->code }}
                        </div>
                        <div class="text-xs text-gray-500">{{ $booking->flight->fromAirport->city }}</div>
                    </div>

                    <div class="relative z-10 bg-gray-50 px-2 text-indigo-500">
                        <svg class="w-6 h-6 transform rotate-90" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z">
                            </path>
                        </svg>
                    </div>

                    <div class="relative z-10 bg-gray-50 px-2">
                        <div class="text-2xl font-bold text-gray-800">
                            {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i') }}</div>
                        <div class="text-sm font-semibold text-gray-600">{{ $booking->flight->toAirport->code }}</div>
                        <div class="text-xs text-gray-500">{{ $booking->flight->toAirport->city }}</div>
                    </div>
                </div>

                <div class="text-center mt-3 text-xs text-gray-400">
                    {{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d F Y') }}
                </div>
            </div>

            <!-- Passenger & Price -->
            <div class="grid grid-cols-2 gap-6 text-sm">
                <div>
                    <h5 class="text-gray-500 mb-1">Nama Penumpang</h5>
                    <p class="font-bold text-gray-800 text-base">{{ $booking->passenger_name }}</p>
                </div>
                <div>
                    <h5 class="text-gray-500 mb-1">Nomor Kursi</h5>
                    <p class="font-bold text-gray-800 text-base">{{ $booking->seat_number ?? 'Auto-Assign' }}</p>
                </div>
                <div class="col-span-2 border-t pt-4 flex justify-between items-center">
                    <span class="text-gray-600 font-medium">Total Harga</span>
                    <span class="text-2xl font-bold text-indigo-600">Rp
                        {{ number_format($booking->total_price, 0, ',', '.') }}</span>
                </div>

                <!-- Payment Details -->
                <div class="col-span-2 border-t pt-4 mt-2">
                    <h5 class="text-sm font-semibold text-gray-800 mb-3">Detail Pembayaran</h5>
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <span class="text-gray-500 block text-xs">Metode Pembayaran</span>
                            <span class="font-medium text-gray-800">
                                {{ $booking->payment_method ? ucwords(str_replace('_', ' ', $booking->payment_method)) : '-' }}
                            </span>
                        </div>
                        <div>
                            <span class="text-gray-500 block text-xs">Waktu Pembayaran</span>
                            <span class="font-medium text-gray-800">
                                {{ $booking->paid_at ? \Carbon\Carbon::parse($booking->paid_at)->translatedFormat('d F Y, H:i') : '-' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cancel Button (Only if pending & waiting payment) -->
            @if ($booking->status === 'pending' && $booking->payment_status == 'waiting_payment')
                <div class="mt-8 pt-6 border-t text-center">
                    <form action="{{ route('user.bookings.destroy', $booking->id) }}" method="POST"
                        onsubmit="return confirm('Yakin ingin membatalkan tiket ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="text-red-500 hover:text-red-700 text-sm font-semibold hover:underline">
                            Batalkan Pesanan Ini
                        </button>
                    </form>
                </div>
            @endif

        </div>
    </div>
</div>
