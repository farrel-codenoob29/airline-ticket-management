<div id="modal-{{ $booking->id }}"
    class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
    <div class="bg-white w-full max-w-xl mx-auto rounded-2xl shadow-xl px-8 py-6 relative">
        <!-- Tombol close -->
        <button onclick="document.getElementById('modal-{{ $booking->id }}').classList.add('hidden')"
            class="absolute top-3 right-4 text-gray-500 hover:text-gray-800 text-2xl">
            &times;
        </button>

        <!-- Header -->
        <div class="text-center mb-6">
            <h2 class="text-2xl font-bold text-indigo-600 mb-1">Detail Tiket Penerbangan</h2>
            <p class="text-sm text-gray-500">
                <strong>{{ $booking->flight->airline->name }}</strong> - Kode: {{ $booking->flight->flight_code }}
            </p>
        </div>

        <!-- Bandara dan Jalur -->
        <div class="bg-white rounded-xl shadow-md p-6 mb-6">
            <div class="flex items-center justify-between text-center">
                {{-- Bandara Asal --}}
                <div class="flex-1 max-w-[45%] overflow-hidden">
                    <h4 class="text-sm text-gray-500 font-medium">Dari</h4>
                    <div class="text-sm md:text-sm font-semibold text-gray-800 truncate"
                        title="{{ $booking->flight->fromAirport->name }}">
                        {{ $booking->flight->fromAirport->name }}
                    </div>
                    <div class="text-sm text-gray-500">{{ $booking->flight->fromAirport->city }}</div>
                </div>

                {{-- Icon Pesawat --}}
                <div class="mx-4 text-3xl text-blue-400">
                    ✈️
                </div>

                {{-- Bandara Tujuan --}}
                <div class="flex-1 max-w-[45%] overflow-hidden">
                    <h4 class="text-sm text-gray-500 font-medium">Tujuan</h4>
                    <div class="text-sm md:text-sm font-semibold text-gray-800 truncate"
                        title="{{ $booking->flight->toAirport->name }}">
                        {{ $booking->flight->toAirport->name }}
                    </div>
                    <div class="text-sm text-gray-500">{{ $booking->flight->toAirport->city }}</div>
                </div>
            </div>
        </div>

        <!-- Jadwal -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <h5 class="text-sm text-gray-500 font-medium">Tanggal Berangkat</h5>
                <p class="text-base font-semibold">
                    {{ \Carbon\Carbon::parse($booking->flight->departure_time)->translatedFormat('d F Y') }}</p>

                <h5 class="text-sm text-gray-500 font-medium mt-3">Jam Berangkat</h5>
                <p class="text-base font-semibold">
                    {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i A') }}</p>
            </div>

            <div>
                <h5 class="text-sm text-gray-500 font-medium">Tanggal Tiba</h5>
                <p class="text-base font-semibold">
                    {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->translatedFormat('d F Y') }}</p>

                <h5 class="text-sm text-gray-500 font-medium mt-3">Jam Tiba</h5>
                <p class="text-base font-semibold">
                    {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i A') }}</p>
            </div>
        </div>

        <!-- Informasi Penumpang -->
        <div class="grid grid-cols-2 gap-4 mb-6">
            <div>
                <h5 class="text-sm text-gray-500 font-medium">Nama Penumpang</h5>
                <p class="text-base font-semibold">{{ $booking->passenger_name }}</p>
            </div>
            <div>
                <h5 class="text-sm text-gray-500 font-medium">Kelas Tiket</h5>
                <p class="text-base font-semibold">{{ ucfirst(str_replace('_', ' ', $booking->ticket_class)) }}</p>
            </div>
            <div>
                <h5 class="text-sm text-gray-500 font-medium">Nomor Kursi</h5>
                <p class="text-base font-semibold">{{ $booking->seat_number ?? '-' }}</p>
            </div>
            <div>
                <h5 class="text-sm text-gray-500 font-medium">Total Harga</h5>
                <p class="text-base font-semibold">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</p>
            </div>
        </div>

        <!-- Status -->
        <div class="text-center mb-4">
            @php
                $statusText = ucfirst($booking->status);
                $statusClass = 'bg-gray-100 text-gray-600';

                if ($booking->status == 'confirmed') {
                    $statusClass = 'bg-green-100 text-green-600';
                } elseif ($booking->status == 'cancelled') {
                    $statusClass = 'bg-red-100 text-red-600';
                    $statusText = 'Ditolak / Cancelled';
                } elseif ($booking->payment_status == 'waiting_payment') {
                    $statusClass = 'bg-red-100 text-red-600';
                    $statusText = 'Menunggu Pembayaran';
                } elseif ($booking->payment_status == 'pending_verification') {
                    $statusClass = 'bg-yellow-100 text-yellow-600';
                    $statusText = 'Verifikasi Admin';
                }
            @endphp
            <span class="inline-block px-4 py-1 rounded-full text-sm font-medium {{ $statusClass }}">
                Status: {{ $statusText }}
            </span>
        </div>

        <!-- Tombol Batalkan -->
        @if ($booking->status === 'pending')
            <form action="{{ route('user.bookings.destroy', $booking->id) }}" method="POST"
                onsubmit="return confirm('Yakin ingin membatalkan tiket ini?')" class="text-center mt-4">
                @csrf
                @method('DELETE')
                <button type="submit"
                    class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-lg font-semibold">
                    Batalkan Tiket
                </button>
            </form>
        @endif
    </div>
</div>
