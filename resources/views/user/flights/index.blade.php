<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header Section -->
            <div class="mb-8 text-center sm:text-left">
                <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">
                    Penerbangan Tersedia
                </h2>
                <p class="mt-2 text-sm text-gray-500">
                    Temukan dan pesan penerbangan terbaik untuk perjalanan Anda.
                </p>
            </div>

            <!-- Flights Grid -->
            <div class="container mx-auto">
                @if ($flights->isEmpty())
                    <div
                        class="flex flex-col items-center justify-center p-12 bg-white rounded-2xl shadow-sm border border-gray-100 text-center">
                        <div class="w-20 h-20 bg-gray-50 rounded-full flex items-center justify-center mb-4">
                            <svg class="w-10 h-10 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                    d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                        </div>
                        <h3 class="text-xl font-medium text-gray-900">Belum ada penerbangan</h3>
                        <p class="text-gray-500 mt-2 max-w-sm">Maaf, saat ini belum ada jadwal penerbangan yang
                            tersedia. Silakan cek kembali nanti.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                        @foreach ($flights as $flight)
                            <div
                                class="group bg-white rounded-3xl shadow-sm hover:shadow-xl transition-all duration-300 border border-gray-100 overflow-hidden flex flex-col">
                                <!-- Card Header -->
                                <div
                                    class="px-6 py-4 border-b border-gray-50 flex items-center justify-between bg-gradient-to-r from-gray-50 to-white">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-10 h-10 rounded-full bg-white shadow-sm flex items-center justify-center text-indigo-600 font-bold text-xs border border-gray-100">
                                            {{ substr($flight->airline->name, 0, 2) }}
                                        </div>
                                        <div>
                                            <h3 class="text-sm font-bold text-gray-900 leading-tight">
                                                {{ $flight->airline->name }}
                                            </h3>
                                            <p class="text-xs text-gray-500 mt-0.5 font-medium">
                                                {{ $flight->flight_code }}
                                            </p>
                                        </div>
                                    </div>
                                    <div
                                        class="w-2 h-2 rounded-full {{ $flight->airline->total_capacity > 0 ? 'bg-green-400' : 'bg-red-400' }}">
                                    </div>
                                </div>

                                <!-- Card Body -->
                                <div class="px-6 py-6 flex-grow flex flex-col justify-center">
                                    <div class="flex items-center justify-between mb-2">
                                        <!-- From -->
                                        <div class="text-start min-w-[30%]">
                                            <div class="text-2xl font-black text-gray-900 tracking-tight">
                                                {{ \Carbon\Carbon::parse($flight->departure_time)->format('H:i') }}
                                            </div>
                                            <div class="text-lg font-bold text-gray-600 mt-0.5">
                                                {{ $flight->fromAirport->code }}
                                            </div>
                                            <div class="text-xs text-gray-400 font-medium truncate max-w-[100px]">
                                                {{ $flight->fromAirport->city }}
                                            </div>
                                        </div>

                                        <!-- Direction Icon -->
                                        <div class="flex-1 px-2 flex flex-col items-center justify-center">
                                            <div class="text-xs text-gray-400 font-medium mb-1">
                                                @php
                                                    $start = \Carbon\Carbon::parse($flight->departure_time);
                                                    $end = \Carbon\Carbon::parse($flight->arrival_time);
                                                    $diff = $start->diff($end);
                                                @endphp
                                                {{ $diff->h }}j {{ $diff->i }}m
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
                                            <div class="text-xs text-gray-400 mt-1 capitalize">
                                                {{-- Direct/Transit? Assuming direct for now --}}
                                                Langsung
                                            </div>
                                        </div>

                                        <!-- To -->
                                        <div class="text-end min-w-[30%]">
                                            <div class="text-2xl font-black text-gray-900 tracking-tight">
                                                {{ \Carbon\Carbon::parse($flight->arrival_time)->format('H:i') }}
                                            </div>
                                            <div class="text-lg font-bold text-gray-600 mt-0.5">
                                                {{ $flight->toAirport->code }}
                                            </div>
                                            <div
                                                class="text-xs text-gray-400 font-medium truncate max-w-[100px] ml-auto">
                                                {{ $flight->toAirport->city }}
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Date Info --}}
                                    <div class="mt-4 flex items-center justify-center">
                                        <div
                                            class="inline-flex items-center px-3 py-1 rounded-full bg-gray-50 border border-gray-100 text-xs font-medium text-gray-500">
                                            <svg class="w-3.5 h-3.5 mr-1.5 text-gray-400" fill="none"
                                                stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                            {{ \Carbon\Carbon::parse($flight->departure_time)->translatedFormat('d F Y') }}
                                        </div>
                                    </div>
                                </div>

                                <!-- Card Footer -->
                                <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 flex items-center gap-3">
                                    <button onclick="showFlightDetails({{ $flight->id }})"
                                        class="flex-1 px-4 py-2.5 border border-gray-300 shadow-sm text-sm font-bold rounded-xl text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                                        Detail
                                    </button>
                                    <button onclick="openBookingModal({{ $flight->id }})"
                                        class="flex-1 px-4 py-2.5 border border-transparent text-sm font-bold rounded-xl text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 shadow-lg shadow-indigo-200 transform hover:-translate-y-0.5 transition-all">
                                        Pilih
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- @include('user.flights.modal.buytiket') --}}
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
