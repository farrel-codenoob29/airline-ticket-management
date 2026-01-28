<x-app-layout>
    <div class="bg-gray-100 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-3xl font-extrabold text-gray-900">Tiket Saya</h2>
                <p class="text-gray-500 mt-2">Kelola pesanan dan lihat status tiket Anda.</p>
            </div>

            <div class="container mx-auto">
                @if ($bookings->isEmpty())
                    <div
                        class="flex flex-col items-center justify-center p-12 bg-white rounded-2xl shadow-sm border border-gray-200 text-center">
                        <div class="bg-indigo-50 p-4 rounded-full mb-4">
                            <svg class="w-12 h-12 text-indigo-400" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 5v2m0 4v2m0 4v2M5 5a2 2 0 00-2 2v3a2 2 0 110 4v3a2 2 0 002 2h14a2 2 0 002-2v-3a2 2 0 110-4V7a2 2 0 00-2-2H5z">
                                </path>
                            </svg>
                        </div>
                        <h3 class="text-lg font-medium text-gray-900">Belum ada booking</h3>
                        <p class="text-gray-500 mt-1 max-w-sm">Anda belum melakukan pemesanan tiket apapun. Yuk cari
                            penerbangan sekarang!</p>
                        <a href="{{ route('user.flights.index') }}"
                            class="mt-6 inline-flex items-center px-6 py-2 border border-transparent text-sm font-bold rounded-xl shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                            Cari Penerbangan
                        </a>
                    </div>
                @else
                    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                        @foreach ($bookings as $booking)
                            <!-- Ticket Card -->
                            <div
                                class="bg-white rounded-3xl shadow-lg border border-gray-100 overflow-hidden relative flex flex-col md:flex-row">
                                <!-- Status Line (Top Mobile / Left Desktop) -->
                                <div
                                    class="h-2 md:h-auto md:w-2
                                    @if ($booking->status == 'confirmed') bg-green-500
                                    @elseif($booking->status == 'cancelled') bg-red-500
                                    @elseif($booking->status == 'expired') bg-gray-400
                                    @elseif($booking->payment_status == 'waiting_payment') bg-orange-500
                                    @elseif($booking->payment_status == 'pending_verification') bg-blue-500
                                    @else bg-gray-300 @endif">
                                </div>

                                <!-- Main Content -->
                                <div class="flex-1 p-6 md:p-8 flex flex-col justify-between">

                                    <!-- Header: Airline & Status -->
                                    <div class="flex justify-between items-start mb-6">
                                        <div>
                                            <div class="flex items-center gap-2">
                                                <span
                                                    class="text-lg font-bold text-gray-900">{{ $booking->flight->airline->name }}</span>
                                                <span
                                                    class="bg-gray-100 text-gray-500 text-xs px-2 py-0.5 rounded font-mono">{{ $booking->flight->flight_code }}</span>
                                            </div>
                                            <div
                                                class="text-xs text-gray-400 mt-1 uppercase tracking-wider font-semibold">
                                                Booking Code: <span
                                                    class="text-indigo-600 font-mono">{{ $booking->booking_code }}</span>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end">
                                            @if ($booking->status == 'confirmed')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-green-100 text-green-700">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-green-500 mr-1.5"></span>
                                                    Confirmed
                                                </span>
                                            @elseif($booking->status == 'cancelled')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-100 text-red-700">
                                                    Cancelled
                                                </span>
                                            @elseif($booking->status == 'expired')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-gray-100 text-gray-700">
                                                    Expired
                                                </span>
                                            @elseif($booking->payment_status == 'waiting_payment')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-orange-100 text-orange-700">
                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-1.5 animate-pulse"></span>
                                                    Menunggu Pembayaran
                                                </span>
                                            @elseif($booking->payment_status == 'pending_verification')
                                                <span
                                                    class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-100 text-blue-700">
                                                    <span
                                                        class="w-1.5 h-1.5 rounded-full bg-blue-500 mr-1.5 animate-pulse"></span>
                                                    Verifikasi Admin
                                                </span>
                                            @else
                                                <span
                                                    class="text-gray-500 text-sm">{{ ucfirst($booking->status) }}</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Route & Time -->
                                    <!-- Route & Time -->
                                    <div class="flex items-center justify-between mb-8 px-4">
                                        <div class="text-start min-w-[30%]">
                                            <div class="text-3xl font-black text-gray-800 tracking-tight">
                                                {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('H:i') }}
                                            </div>
                                            <div class="text-sm font-bold text-gray-500 mt-1">
                                                {{ $booking->flight->fromAirport->code }}
                                            </div>
                                            <div class="text-xs text-gray-400 truncate max-w-[100px]">
                                                {{ $booking->flight->fromAirport->city }}
                                            </div>
                                        </div>

                                        <div class="flex-1 flex flex-col items-center justify-center px-2 relative">
                                            <div class="text-xs font-bold text-gray-400 mb-1">
                                                {{ \Carbon\Carbon::parse($booking->flight->departure_time)->format('d M') }}
                                            </div>
                                            <div class="w-full relative flex items-center justify-center">
                                                <div
                                                    class="absolute h-0.5 bg-gray-200 w-full top-1/2 transform -translate-y-1/2">
                                                </div>
                                                <div class="relative z-10 bg-white px-2">
                                                    <svg class="w-5 h-5 text-indigo-500 transform rotate-90"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="text-xs text-gray-400 mt-1">
                                                @php
                                                    $start = \Carbon\Carbon::parse($booking->flight->departure_time);
                                                    $end = \Carbon\Carbon::parse($booking->flight->arrival_time);
                                                    $diff = $start->diff($end);
                                                @endphp
                                                {{ $diff->h }}j {{ $diff->i }}m
                                            </div>
                                        </div>

                                        <div class="text-end min-w-[30%]">
                                            <div class="text-3xl font-black text-gray-800 tracking-tight">
                                                {{ \Carbon\Carbon::parse($booking->flight->arrival_time)->format('H:i') }}
                                            </div>
                                            <div class="text-sm font-bold text-gray-500 mt-1">
                                                {{ $booking->flight->toAirport->code }}
                                            </div>
                                            <div class="text-xs text-gray-400 truncate max-w-[100px] ml-auto">
                                                {{ $booking->flight->toAirport->city }}
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Passenger & Seat Info -->
                                    <div
                                        class="flex flex-wrap gap-4 text-sm text-gray-600 bg-gray-50 p-4 rounded-xl border border-gray-100">
                                        <div class="flex items-center mr-4">
                                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z">
                                                </path>
                                            </svg>
                                            <span
                                                class="font-semibold text-gray-800">{{ $booking->passenger_name }}</span>
                                        </div>
                                        <div class="flex items-center mr-4">
                                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4">
                                                </path>
                                            </svg>
                                            <span>{{ ucfirst(str_replace('_', ' ', $booking->ticket_class)) }}</span>
                                        </div>
                                        <div class="flex items-center">
                                            <svg class="w-4 h-4 text-gray-400 mr-2" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M20 7l-8-4-8 4m16 0l-8 4-8-4m16 0l-8 4-8-4M4 7v10l8 4 8-4V7M9 21v-4a2 2 0 012-2h2a2 2 0 012 2v4">
                                                </path>
                                            </svg>
                                            <span
                                                class="font-mono font-bold">{{ $booking->seat_number ?? 'TBA' }}</span>
                                        </div>
                                    </div>

                                </div>

                                <!-- Action Section (Right / Bottom) -->
                                <div
                                    class="bg-gray-50 border-l border-dashed border-gray-200 p-6 flex flex-col justify-center items-center gap-3 md:w-48 relative">
                                    <!-- Cutout Circles for "Ticket" look -->
                                    <div class="absolute -top-3 -left-3 w-6 h-6 bg-gray-100 rounded-full"></div>
                                    <div class="absolute -bottom-3 -left-3 w-6 h-6 bg-gray-100 rounded-full"></div>

                                    <div class="text-center mb-2">
                                        <p class="text-xs text-gray-400 uppercase">Total</p>
                                        <p class="text-lg font-bold text-gray-900">Rp
                                            {{ number_format($booking->total_price, 0, ',', '.') }}</p>
                                    </div>

                                    <button onclick="openModal({{ $booking->id }})"
                                        class="w-full py-2 px-4 border border-gray-300 rounded-xl text-sm font-medium text-gray-700 bg-white hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                        Detail
                                    </button>

                                    @if ($booking->payment_status == 'waiting_payment')
                                        <a href="{{ route('user.payment.index', $booking->booking_code) }}"
                                            class="w-full text-center py-2 px-4 border border-transparent rounded-xl text-sm font-bold text-white bg-orange-500 hover:bg-orange-600 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition-colors shadow-sm">
                                            Bayar
                                        </a>
                                        @if ($booking->status === 'pending')
                                            <form action="{{ route('user.bookings.destroy', $booking->id) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin membatalkan tiket ini?')"
                                                class="w-full">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="w-full py-2 px-4 text-xs font-semibold text-red-600 hover:text-red-800 hover:bg-red-50 rounded-xl transition-colors">
                                                    Batalkan
                                                </button>
                                            </form>
                                        @endif
                                    @elseif(in_array($booking->status, ['cancelled', 'expired', 'rejected']))
                                        <form action="{{ route('user.bookings.destroy', $booking->id) }}"
                                            method="POST" onsubmit="return confirm('Hapus riwayat booking ini?')"
                                            class="w-full">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="w-full py-2 px-4 border border-red-200 rounded-xl text-sm font-medium text-red-600 hover:bg-red-50 transition-colors">
                                                Hapus
                                            </button>
                                        </form>
                                    @endif

                                    @if ($booking->status == 'confirmed')
                                        <a href="{{ route('user.bookings.ticket', $booking->id) }}" target="_blank"
                                            class="w-full py-2 px-4 rounded-xl text-sm font-medium text-indigo-600 bg-indigo-50 hover:bg-indigo-100 transition-colors flex items-center justify-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                                </path>
                                            </svg>
                                            E-Ticket
                                        </a>
                                    @endif

                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Container --}}
    <div id="modal-container"></div>

    {{-- Modal script --}}
    <script>
        function openModal(id) {
            // Show loading or just fetch
            const container = document.getElementById('modal-container');
            container.innerHTML = `
                <div id="loading-modal" class="fixed inset-0 bg-black bg-opacity-60 backdrop-blur-sm flex items-center justify-center z-50 transition-opacity">
                    <div class="bg-white p-6 rounded-2xl shadow-2xl flex flex-col items-center animate-bounce-small">
                        <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-600 mb-4"></div>
                        <span class="text-gray-700 font-medium">Memuat detail tiket...</span>
                    </div>
                </div>
            `;

            fetch(`/user/bookings/${id}/modal`)
                .then(response => response.text())
                .then(html => {
                    container.innerHTML = html;
                    const modal = container.querySelector('[id^="modal-"]');
                    modal.classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error fetching modal:', error);
                    container.innerHTML = '';
                    alert('Gagal memuat detail tiket. Silakan coba lagi.');
                });
        }

        // Auto-refresh page every 60 seconds
        setTimeout(function() {
            window.location.reload();
        }, 60000);
    </script>
    <style>
        .animate-bounce-small {
            animation: bounce-small 0.5s infinite alternate;
        }

        @keyframes bounce-small {
            from {
                transform: translateY(0);
            }

            to {
                transform: translateY(-5px);
            }
        }
    </style>
</x-app-layout>
