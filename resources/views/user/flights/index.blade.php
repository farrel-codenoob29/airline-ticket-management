<x-app-layout>
    <div class="bg-gray-50 min-h-screen pb-20 -mt-24">
        <!-- Hero Section -->
        <div class="relative bg-indigo-900 text-white overflow-hidden rounded-b-[3rem] shadow-xl mb-12">
            <div class="absolute inset-0">
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-900 via-indigo-800 to-purple-900 opacity-95">
                </div>
                <!-- Decorative Shapes -->
                <div
                    class="absolute top-0 right-0 -tr-40 w-96 h-96 bg-purple-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob">
                </div>
                <div
                    class="absolute bottom-0 left-0 -bl-40 w-96 h-96 bg-indigo-500 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-blob animation-delay-2000">
                </div>
            </div>

            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-32 pb-20 lg:pt-40 lg:pb-24 text-center">
                <h1 class="text-4xl md:text-6xl font-extrabold tracking-tight mb-6 leading-tight">
                    Temukan Penerbangan <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-200 to-purple-200">Impian
                        Anda</span>
                </h1>
                <p class="mt-4 max-w-2xl mx-auto text-xl text-indigo-100 font-light">
                    Harga terbaik, maskapai terpercaya, dan pengalaman pemesanan yang menyenangkan.
                </p>
            </div>
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 -mt-10 relative z-10">
            <!-- Flights Grid -->
            <div class="container mx-auto">
                @if ($flights->isEmpty())
                    <div
                        class="flex flex-col items-center justify-center p-16 bg-white rounded-3xl shadow-lg border border-gray-100 text-center">
                        <div
                            class="w-24 h-24 bg-indigo-50 rounded-full flex items-center justify-center mb-6 animate-pulse">
                            <svg class="w-12 h-12 text-indigo-400" fill="none" viewBox="0 0 24 24"
                                stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gray-900 mb-2">Belum ada penerbangan</h3>
                        <p class="text-gray-500 max-w-md mx-auto">Maaf, saat ini belum ada jadwal penerbangan yang
                            tersedia. Silakan cek kembali nanti untuk penawaran menarik.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach ($flights as $flight)
                            <div
                                class="group relative bg-white rounded-3xl shadow-md hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 flex flex-col overflow-hidden border border-gray-100">

                                <!-- Top: Airline & Route -->
                                <div class="p-6 pb-8 bg-white relative">
                                    <div class="flex items-center justify-between mb-6">
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="w-12 h-12 rounded-xl bg-gray-50 flex items-center justify-center text-indigo-600 font-bold text-sm border border-gray-100 shadow-inner">
                                                {{ substr($flight->airline->name, 0, 2) }}
                                            </div>
                                            <div>
                                                <h3 class="font-bold text-gray-900 text-base leading-tight">
                                                    {{ $flight->airline->name }}</h3>
                                                <p
                                                    class="text-xs text-gray-500 font-medium bg-gray-100 inline-block px-1.5 py-0.5 rounded mt-1">
                                                    {{ $flight->flight_code }}</p>
                                            </div>
                                        </div>
                                        <div class="flex flex-col items-end">
                                            <div
                                                class="flex items-center gap-1.5 {{ $flight->airline->total_capacity > 0 ? 'text-green-600 bg-green-50' : 'text-red-600 bg-red-50' }} px-2 py-1 rounded-lg text-xs font-bold">
                                                <div
                                                    class="w-1.5 h-1.5 rounded-full {{ $flight->airline->total_capacity > 0 ? 'bg-green-500 animate-pulse' : 'bg-red-500' }}">
                                                </div>
                                                {{ $flight->airline->total_capacity > 0 ? 'Tersedia' : 'Penuh' }}
                                            </div>
                                        </div>
                                    </div>

                                    <div class="flex items-center justify-between relative px-2">
                                        <!-- Departure -->
                                        <div class="text-left">
                                            <div class="text-3xl font-black text-gray-800 tracking-tight">
                                                {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                                            </div>
                                            <div class="text-lg font-bold text-gray-500">
                                                {{ $flight->fromAirport->code }}</div>
                                            <p class="text-xs text-gray-400 truncate max-w-[80px]">
                                                {{ $flight->fromAirport->city }}</p>
                                        </div>

                                        <!-- Graphic -->
                                        <div class="flex-1 px-4 flex flex-col items-center">
                                            <div
                                                class="text-[10px] font-bold text-gray-400 uppercase tracking-widest mb-1">
                                                @php
                                                    $start = \Carbon\Carbon::parse($flight->departure_time);
                                                    $end = \Carbon\Carbon::parse($flight->arrival_time);
                                                    $diff = $start->diff($end);
                                                @endphp
                                                {{ $diff->h }}j {{ $diff->i }}m
                                            </div>
                                            <div class="w-full relative flex items-center justify-center">
                                                <div class="absolute h-0.5 bg-gray-200 w-full rounded-full"></div>
                                                <div
                                                    class="relative z-10 bg-white px-2 transform group-hover:translate-x-4 transition-transform duration-500">
                                                    <svg class="w-6 h-6 text-indigo-500 drop-shadow-sm transform rotate-90"
                                                        fill="currentColor" viewBox="0 0 20 20">
                                                        <path
                                                            d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z" />
                                                    </svg>
                                                </div>
                                            </div>
                                            <div class="text-[10px] text-indigo-500 font-bold mt-1 uppercase">Direct
                                            </div>
                                        </div>

                                        <!-- Arrival -->
                                        <div class="text-right">
                                            <div class="text-3xl font-black text-gray-800 tracking-tight">
                                                {{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}
                                            </div>
                                            <div class="text-lg font-bold text-gray-500">{{ $flight->toAirport->code }}
                                            </div>
                                            <p class="text-xs text-gray-400 truncate max-w-[80px] ml-auto">
                                                {{ $flight->toAirport->city }}</p>
                                        </div>
                                    </div>
                                </div>

                                <!-- Tear-off Divider -->
                                <div class="relative flex items-center justify-between">
                                    <div class="w-6 h-6 rounded-full bg-gray-50 -ml-3"></div>
                                    <div class="flex-1 border-t-2 border-dashed border-gray-200 mx-2"></div>
                                    <div class="w-6 h-6 rounded-full bg-gray-50 -mr-3"></div>
                                </div>

                                <!-- Bottom: Price & Action -->
                                <div class="p-6 bg-gray-50/50 flex items-center justify-between">
                                    <div>
                                        <p class="text-xs text-gray-500 font-medium mb-1">Mulai dari</p>
                                        <p class="text-xl font-black text-indigo-700">Rp
                                            {{ number_format($flight->price_economy, 0, ',', '.') }}</p>
                                    </div>
                                    <div class="flex gap-2">
                                        <button onclick="showFlightDetails({{ $flight->id }})"
                                            class="w-10 h-10 flex items-center justify-center rounded-xl border border-gray-200 text-gray-500 hover:text-indigo-600 hover:bg-white hover:border-indigo-200 transition-all font-bold group-hover:shadow-sm">
                                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                            </svg>
                                        </button>
                                        <button onclick="openBookingModal({{ $flight->id }})"
                                            class="px-5 py-2.5 bg-indigo-600 text-white text-sm font-bold rounded-xl shadow-lg shadow-indigo-200 hover:bg-indigo-700 hover:shadow-indigo-300 transform active:scale-95 transition-all flex items-center gap-2">
                                            Pilih
                                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24"
                                                stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            @include('user.flights.modal.show')
            @include('user.flights.modal.booking_stepper')

            @push('scripts')
                <script>
                    function showFlightDetails(flightId) {
                        const modal = document.getElementById('flightModal');
                        const detailsContainer = document.getElementById('flightDetails');

                        modal.classList.remove('hidden');
                        modal.classList.add('flex');
                        detailsContainer.innerHTML =
                            `<div class="flex justify-center p-8"><svg class="animate-spin h-8 w-8 text-blue-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg></div>`;

                        fetch(`/user/flights/${flightId}`)
                            .then(response => response.json())
                            .then(flight => {
                                detailsContainer.innerHTML = `
                                    <div class="bg-white rounded-2xl overflow-hidden">
                                        <!-- Header -->
                                        <div class="bg-gradient-to-r from-blue-600 to-indigo-700 p-6 text-white relative overflow-hidden">
                                            <svg class="absolute top-0 right-0 h-40 w-40 text-white opacity-10 transform translate-x-10 -translate-y-10 rotate-12" fill="currentColor" viewBox="0 0 24 24"><path d="M2 12h20M2 12l9-7M2 12l9 7" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                            
                                            <h2 class="text-2xl font-bold relative z-10">${flight.airline}</h2>
                                            <p class="text-blue-100 font-medium relative z-10">${flight.flight_code}</p>
                                        </div>

                                        <div class="p-6">
                                            <!-- Route Info -->
                                            <div class="flex items-center justify-between mb-8">
                                                <div class="text-center">
                                                    <span class="text-4xl font-black text-gray-800">${flight.from_airport.code}</span>
                                                    <p class="text-sm text-gray-500 mt-1">${flight.from_airport.city}</p>
                                                    <p class="text-xs font-mono text-gray-400 mt-0.5">${flight.departure_time}</p>
                                                </div>
                                                
                                                <div class="flex-1 px-6 flex flex-col items-center">
                                                    <div class="w-full border-t-2 border-dashed border-gray-300 relative my-2">
                                                        <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 bg-white px-2">
                                                            <svg class="w-6 h-6 text-gray-400 transform rotate-90" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
                                                        </div>
                                                    </div>
                                                    <span class="text-xs font-medium text-gray-500 bg-gray-100 px-2 py-1 rounded-full mt-2">${flight.departure_date}</span>
                                                </div>

                                                <div class="text-center">
                                                    <span class="text-4xl font-black text-gray-800">${flight.to_airport.code}</span>
                                                    <p class="text-sm text-gray-500 mt-1">${flight.to_airport.city}</p>
                                                     <p class="text-xs font-mono text-gray-400 mt-0.5">${flight.arrival_time}</p>
                                                </div>
                                            </div>

                                            <div class="grid grid-cols-2 gap-4">
                                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                                    <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Kapasitas</p>
                                                    <p class="font-bold text-gray-800">${flight.capacity} Kursi</p>
                                                </div>
                                                <div class="bg-gray-50 p-4 rounded-xl border border-gray-100">
                                                     <p class="text-xs text-gray-400 uppercase font-bold tracking-wider mb-1">Kelas Tersedia</p>
                                                     <div class="space-y-1">
                                                        ${flight.airline_capacities.economy > 0 ? `<div class="flex justify-between text-xs"><span class="text-gray-600">Economy</span><span class="font-bold text-gray-800">${flight.airline_capacities.economy}</span></div>` : ''}
                                                        ${flight.airline_capacities.business > 0 ? `<div class="flex justify-between text-xs"><span class="text-indigo-600">Business</span><span class="font-bold text-indigo-800">${flight.airline_capacities.business}</span></div>` : ''}
                                                        ${flight.airline_capacities.first_class > 0 ? `<div class="flex justify-between text-xs"><span class="text-purple-600">First Class</span><span class="font-bold text-purple-800">${flight.airline_capacities.first_class}</span></div>` : ''}
                                                     </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    `;
                            })
                            .catch(() => {
                                detailsContainer.innerHTML =
                                    `<p class="text-sm text-center text-red-500 p-6">Gagal memuat data penerbangan.</p>`;
                            });
                    }

                    function closeFlightModal() {
                        const modal = document.getElementById('flightModal');
                        modal.classList.remove('flex');
                        modal.classList.add('hidden');
                    }
                </script>
            @endpush

        </div>
    </div>
</x-app-layout>
