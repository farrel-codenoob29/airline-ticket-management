<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Ringkasan Pembayaran') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-xl sm:rounded-lg">
                <div class="p-8">

                    <div class="text-center mb-8">
                        <h3 class="text-2xl font-bold text-gray-800">Konfirmasi Pesanan</h3>
                        <p class="text-gray-500">Mohon periksa kembali detail pesanan Anda sebelum melanjutkan
                            pembayaran.</p>
                    </div>

                    <!-- Flight Details -->
                    <div class="bg-indigo-50 rounded-lg p-6 mb-8 border border-indigo-100">
                        <div class="flex justify-between items-center mb-4">
                            <h4 class="text-lg font-bold text-indigo-700">{{ $flight->airline->name }}</h4>
                            <span
                                class="bg-white text-indigo-600 py-1 px-3 rounded-full text-sm font-semibold border border-indigo-200">{{ $flight->flight_code }}</span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 text-sm">
                            <div>
                                <p class="text-gray-500 font-medium">Keberangkatan</p>
                                <p class="text-lg font-bold text-gray-800">{{ $flight->fromAirport->city }}
                                    ({{ $flight->fromAirport->code }})</p>
                                <p class="text-gray-600">
                                    {{ \Carbon\Carbon::parse($flight->departure_time)->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>
                            <div class="flex items-center justify-center text-gray-400">
                                <svg class="w-6 h-6 transform rotate-90 md:rotate-0" fill="currentColor"
                                    viewBox="0 0 20 20">
                                    <path
                                        d="M10.293 3.293a1 1 0 011.414 0l6 6a1 1 0 010 1.414l-6 6a1 1 0 01-1.414-1.414L14.586 11H3a1 1 0 110-2h11.586l-4.293-4.293a1 1 0 010-1.414z" />
                                </svg>
                            </div>
                            <div class="text-right md:text-left">
                                <p class="text-gray-500 font-medium">Kedatangan</p>
                                <p class="text-lg font-bold text-gray-800">{{ $flight->toAirport->city }}
                                    ({{ $flight->toAirport->code }})</p>
                                <p class="text-gray-600">
                                    {{ \Carbon\Carbon::parse($flight->arrival_time)->translatedFormat('d F Y, H:i') }}
                                </p>
                            </div>
                        </div>
                        <div class="mt-4 pt-4 border-t border-indigo-100">
                            <p class="text-sm text-gray-600"><strong>Kelas Tiket:</strong>
                                {{ ucfirst(str_replace('_', ' ', $ticketClass)) }}</p>
                        </div>
                    </div>

                    <!-- Passenger Invoice -->
                    <div class="mb-8">
                        <h4 class="text-lg font-bold text-gray-800 mb-4 border-b pb-2">Detail Penumpang & Kursi</h4>
                        <div class="bg-gray-50 rounded-lg overflow-hidden border">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            No</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Nama Penumpang</th>
                                        <th
                                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Kursi</th>
                                        <th
                                            class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            Harga</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($data['passengers'] as $index => $passenger)
                                        <tr>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                {{ $index + 1 }}</td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                                {{ $passenger['title'] }}. {{ $passenger['name'] }}
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                <span
                                                    class="bg-indigo-100 text-indigo-800 py-1 px-2 rounded font-bold">{{ $selectedSeats[$index] }}</span>
                                            </td>
                                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 text-right">
                                                Rp {{ number_format($unitPrice, 0, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                    <tr class="bg-gray-50">
                                        <td colspan="3" class="px-6 py-4 text-right font-bold text-gray-700">Total
                                            Pembayaran</td>
                                        <td class="px-6 py-4 text-right font-bold text-indigo-700 text-lg">
                                            Rp {{ number_format($totalPrice, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Contact Details -->
                    <div class="mb-8 bg-yellow-50 p-4 rounded border border-yellow-200">
                        <h4 class="text-sm font-bold text-yellow-800 mb-1">Kontak Pemesan</h4>
                        <p class="text-sm text-yellow-700">E-Tiket dan bukti pembayaran akan dikirimkan ke:
                            <strong>{{ $data['passenger_email'] }}</strong></p>
                    </div>

                    <!-- Action Buttons -->
                    <form action="{{ route('user.bookings.store') }}" method="POST" class="flex justify-end gap-4">
                        @csrf
                        <!-- Pass hidden fields -->
                        <input type="hidden" name="flight_id" value="{{ $flight->id }}">
                        <input type="hidden" name="ticket_class" value="{{ $ticketClass }}">
                        <input type="hidden" name="passenger_email" value="{{ $data['passenger_email'] }}">

                        @foreach ($data['passengers'] as $index => $passenger)
                            <input type="hidden" name="passengers[{{ $index }}][title]"
                                value="{{ $passenger['title'] }}">
                            <input type="hidden" name="passengers[{{ $index }}][name]"
                                value="{{ $passenger['name'] }}">
                            <input type="hidden" name="selected_seats[]" value="{{ $selectedSeats[$index] }}">
                        @endforeach

                        <a href="{{ url()->previous() }}"
                            class="px-6 py-3 bg-gray-200 text-gray-700 font-semibold rounded-lg hover:bg-gray-300 transition">Kembali</a>
                        <button type="submit"
                            class="px-6 py-3 bg-indigo-600 text-white font-bold rounded-lg hover:bg-indigo-700 shadow-lg transition transform hover:scale-105">
                            Konfirmasi & Bayar
                        </button>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>
